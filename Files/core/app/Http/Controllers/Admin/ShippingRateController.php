<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use App\Models\ShippingRate;
use App\Models\ShippingZone;
use App\Traits\Crud;

class ShippingRateController extends Controller
{
    protected $title        = 'Manage Shipping Rate';
    protected $model        = ShippingRate::class;
    protected $view         = 'admin.shipping.rate.';
    protected $searchable   = ['name'];
    protected $operationFor = 'Shipping Rate';

    use Crud;

    public function __construct()
    {
        $this->relationalData['zones'] = [
            'data'          => ShippingZone::active()->get(),
            'relation_name' => 'zone'
        ];
        $this->relationalData['methods'] = [
            'data'          => ShippingMethod::active()->get(),
            'relation_name' => 'method'
        ];
    }

    public function validation($request)
    {
        return $request->validate([
            'shipping_zone_id'       => 'required|exists:shipping_zones,id',
            'shipping_method_id'     => 'required|exists:shipping_methods,id',
            'amount'                 => 'required|numeric|min:0',
            'min_order_amount'       => 'required|integer|min:0',
            'max_order_amount'       => 'required|integer|min:0',
            'is_cod'                 => 'sometimes',
            'expected_delivery_days' => 'required|integer|min:0',
        ]);
    }


}
