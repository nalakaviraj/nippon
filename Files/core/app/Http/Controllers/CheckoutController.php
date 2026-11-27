<?php

namespace App\Http\Controllers;

use App\Constants\Status;
use App\Ecommerce\Cart\CartManager;
use App\Ecommerce\Order\OrderManager;
use App\Models\Address;
use App\Models\Deposit;
use App\Models\GatewayCurrency;
use App\Models\Guest;
use App\Models\ShippingZone;
use Illuminate\Http\Request;

class CheckoutController extends Controller {
    public function checkout(CartManager $cartManager) {
        $pageTitle = 'Checkout';

        if (blank($cartManager->getItems())) {
            return to_route('home');
        }

        $shippingZones = ShippingZone::active()->get();

        $addresses = auth()->check() ? Address::where('user_id', auth()->id())->get() : null;

        return view('Template::checkout', compact('pageTitle', 'shippingZones', 'addresses'));
    }

    public function storeCheckout(Request $request) {
        $countryData  = (array) json_decode(file_get_contents(resource_path('views/partials/country.json')));
        $countryCodes = implode(',', array_keys($countryData));
        $mobileCodes  = implode(',', array_column($countryData, 'dial_code'));
        $countries    = implode(',', array_column($countryData, 'country'));

        $user = auth()->user();

        $request->validate([
            'shipping_rate_id' => 'required|exists:shipping_rates,id',
            'firstname'        => 'required',
            'lastname'         => 'required',
            'email'            => 'required|email|unique:guests',
            'country_code'     => 'required|in:' . $countryCodes,
            'country'          => 'required|in:' . $countries,
            'mobile_code'      => 'required|in:' . $mobileCodes,
            'mobile'           => ['required', 'regex:/^([0-9]*)$/'],
        ], [
            'shipping_rate_id.required' => 'Shipping address is required',
        ]);

        if (!$user) {
            $guest               = new Guest();
            $guest->firstname    = $request->firstname;
            $guest->lastname     = $request->lastname;
            $guest->country_name = $request->country;
            $guest->dial_code    = $request->mobile_code;
            $guest->country_code = $request->country_code;
            $guest->mobile       = $request->mobile;
            $guest->email        = $request->email;
            $guest->address      = $request->address;
            $guest->state        = $request->state;
            $guest->city         = $request->city;
            $guest->zip          = $request->zip;
            $guest->session_id   = session()->getId();
            $guest->save();

            session()->put('guestId', $guest->id);
        }

        $shippingData = [
            'firstname' => $request->firstname,
            'lastname'  => $request->lastname,
            'mobile'    => $request->dial_code . $request->mobile,
            'email'     => $request->email,
            'address'   => $request->address,
            'state'     => $request->state,
            'city'      => $request->city,
            'zip'       => $request->zip,
            'country'   => $request->country,
        ];

        session()->put('shipping_rate_id', $request->shipping_rate_id);
        session()->put('shipping_data', $shippingData);

        $notify[] = ['success', 'Please complete the payment'];
        return to_route('checkout.payment')->withNotify($notify);
    }

    public function checkoutPayment() {
        $pageTitle = 'Payment';

        $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', Status::ENABLE);
        })->with('method')->orderby('name')->get();

        return view('Template::payment', compact('gatewayCurrency', 'pageTitle'));
    }

    public function checkoutPaymentInsert(Request $request) {
        $rules = [
            'amount' => 'required|numeric|gt:0',
        ];

        if (!$request->has('cod')) {
            $rules['gateway']  = 'required';
            $rules['currency'] = 'required';
        }

        $request->validate($rules);
        $cartManager = app('ecommerce.engine')->cartManager;
        $cartSummary = $cartManager->getCartSummary();
        $amount      = $cartSummary->payable;

        if (!$request->has('cod')) {
            $gate = GatewayCurrency::whereHas('method', function ($gate) {
                $gate->where('status', Status::ENABLE);
            })->where('method_code', $request->gateway)->where('currency', $request->currency)->first();

            if (!$gate) {
                $notify[] = ['error', 'Invalid gateway'];
                return back()->withNotify($notify);
            }

            if ($gate->min_amount > $amount || $gate->max_amount < $amount) {
                $notify[] = ['error', 'Please follow deposit limit'];
                return back()->withNotify($notify);
            }

            $charge      = $gate->fixed_charge + ($amount * $gate->percent_charge / 100);
            $payable     = $amount + $charge;
            $finalAmount = $payable * $gate->rate;
        }

        if (session()->has('guestId')) {
            $guest = Guest::where('id', session('guestId'))->firstOrFail();
        } else {
            $user = auth()->user();
        }

        $shippingData = session()->has('shipping_data') ? session('shipping_data') : [];

        $order = (new OrderManager)->createOrder(
            $cartManager->getItems(),
            $cartManager->getCartSummary(),
            $guest ?? null,
            $user ?? null,
            $request->has('cod'),
            $shippingData
        );

        if (!$request->has('cod')) {
            $data                  = new Deposit();
            $data->guest_id        = $guest->id ?? 0;
            $data->user_id         = auth()->check() ? auth()->id() : 0;
            $data->order_id        = $order?->id;
            $data->method_code     = $gate->method_code;
            $data->method_currency = strtoupper($gate->currency);
            $data->amount          = $amount;
            $data->charge          = $charge;
            $data->rate            = $gate->rate;
            $data->final_amount    = $finalAmount;
            $data->btc_amount      = 0;
            $data->btc_wallet      = "";
            $data->trx             = getTrx();
            $data->success_url     = route('order.confirmation', shortEncrypt($order->order_number));
            $data->failed_url      = route('shopping_cart');
            $data->save();
            session()->put('Track', $data->trx);
            return to_route('deposit.confirm');
        }

        $notify[] = ['success', 'Your order has been confirmed'];
        return to_route('order.confirmation', ['orderNumber' => shortEncrypt($order->order_number)])->withNotify($notify);
    }
}
