<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AddressController extends Controller
{
    public function list()
    {
        $pageTitle = 'Address List';
        $user      = auth()->user();
        $addresses = $user->addresses()->paginate(getPaginate());

        $info       = json_decode(json_encode(getIpInfo()), true);
        $mobileCode = isset($info['code']) ? implode(',', $info['code']) : '';
        $countries  = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        return view('Template::user.address_list', compact('pageTitle', 'addresses', 'user', 'countries', 'mobileCode'));
    }

    public function save(Request $request, $id = null)
    {
        $countryData  = (array) json_decode(file_get_contents(resource_path('views/partials/country.json')));
        $countryCodes = implode(',', array_keys($countryData));
        $mobileCodes  = implode(',', array_column($countryData, 'dial_code'));
        $countries    = implode(',', array_column($countryData, 'country'));

        $request->validate([
            'title'        => 'required|string|max:255',
            'firstname'    => 'required|string|max:255',
            'lastname'     => 'required|string|max:255',
            'mobile'       => 'required|string|max:20',
            'country_code' => 'required|in:' . $countryCodes,
            'country'      => 'required|in:' . $countries,
            'mobile_code'  => 'required|in:' . $mobileCodes,
            'mobile'       => ['required', 'regex:/^([0-9]*)$/', Rule::unique('users')->where('dial_code', $request->mobile_code)],
            'email'        => 'required|email|max:255',
            'city'         => 'required|string|max:255',
            'zip'          => 'required|string|max:20',
            'country'      => 'required|string|max:100',
            'address'      => 'required|string',
        ]);

        $address = $id ? Address::findOrFail($id) : new Address();

        $address->title        = $request->title;
        $address->firstname    = $request->firstname;
        $address->lastname     = $request->lastname;
        $address->dial_code    = $request->mobile_code;
        $address->mobile       = $request->mobile;
        $address->email        = $request->email;
        $address->city         = $request->city;
        $address->state        = $request->state;
        $address->zip          = $request->zip;
        $address->country_name = $request->country;
        $address->country_code = $request->country_code;
        $address->user_id      = auth()->id() ?? 0;
        $address->address      = $request->address;
        $address->save();

        $notify[] = ['success', 'Address saved successfully'];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return Address::changeStatus($id);
    }
}
