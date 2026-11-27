<?php

namespace App\Http\Controllers;

use App\Ecommerce\Cart\CartManager;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller {
    protected $cartManager;

    public function __construct() {
        $this->cartManager =  app('ecommerce.engine')->cartManager;
    }

    public function cart() {
        $pageTitle = 'Shopping Cart';
        $cartManager = $this->cartManager;
        return view('Template::cart', compact('pageTitle', 'cartManager'));
    }

    public function addToCart(Request $request, $slug) {
        if (is_array($request->quantity)) {
            $productIds = array_keys($request->quantity ?? []);
            $products = Product::active()->whereIn('id', $productIds)->get();
        } else {
            $products = Product::active()->where('slug', $slug)->get();
        }

        $notify = [];
        foreach ($products as $product) {
            try {
                $manager = $this->cartManager;
                $result = $manager->add(
                    $product->slug,
                    $request->input('attribute_values', []),
                    is_array($request->quantity) ? $request->quantity[$product->id] : $request->input('quantity', 1),
                    $request->has('single')
                );

                /** only simple product can be added to cart from product card */
                if (array_key_exists('success', $result) && !$result['success']) {
                    return response()->json([
                        'redirect_url' => $result['redirect_url']
                    ]);
                }
                $notify[] = [
                    'status' => 'success',
                    'message' => '"' . $product->name . '" added to the cart',
                    'cart_item'  => $result['item'],
                    'cart_count' => $result['count'],
                    'cart_summary' => $result['cartSummary'],
                ];
            } catch (\Exception $e) {
                $message = is_array($request->quantity) ? $e->getMessage() . ' for "' . $product->name . '"' : $e->getMessage();
                $notify[] = [
                    'status' => 'error',
                    'message' => $message,
                ];
            }
        }

        return response()->json($notify);
    }

    public function updateCart(Request $request) {
        try {
            $cartId = $request->id;
            $quantity = $request->quantity;
            $cartManager = $this->cartManager;
            $data = $cartManager->update($cartId, $quantity);
            $item = $data['item'];
            $cartSummary = $data['summary'];

            return responseSuccess('cart_updated', [['Cart updated successfully']], [
                'item_subtotal' => showAmount($item['subtotal']),
                'summary' => $cartSummary,
                'summary_html' => view('components.cart.' . activeTemplateName() . '.summary', compact('cartSummary'))->render()
            ]);
        } catch (\Exception $e) {
            return responseError('cart_error', [$e->getMessage()]);
        }
    }

    public function removeCart(Request $request) {
        try {
            $cartId = $request->id;

            $cartManager = $this->cartManager;
            $data = $cartManager->remove($cartId);
            $cartSummary = $data['summary'];
            $cartCount = $cartSummary->cart_count;

            return responseSuccess('cart_removed', [['Item removed from cart']], [
                'summary_html' => view('components.cart.' . activeTemplateName() . '.summary', compact('cartSummary'))->render(),
                'summary' => $cartSummary,
                'cart_count' => $cartCount,
            ]);
        } catch (\Exception $e) {
            return responseError('cart_error', [$e->getMessage()]);
        }
    }

    public function shippingRates(CartManager $cartManager, $zoneId) {
        $shippingRates = $cartManager->shippingRates($zoneId);

        $view = view('Template::partials.shipping_rates', compact('shippingRates'))->render();

        return responseSuccess('shipping_zone', [['Fetched shipping zones']], ['view' => $view]);
    }

    public function showSingleCart($productId, $variationId = null) {
        $variationId = $variationId == 'null' ? null : $variationId;
        $cartItem = $this->cartManager->getCartItem($productId, $variationId);
        return view('Template::partials.sidebar_cart_item', compact('cartItem'));
    }
}
