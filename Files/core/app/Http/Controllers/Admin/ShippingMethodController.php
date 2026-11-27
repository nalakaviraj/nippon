<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use App\Traits\Crud;

class ShippingMethodController extends Controller
{
    protected $title        = 'Manage Shipping Methods';
    protected $model        = ShippingMethod::class;
    protected $view         = 'admin.shipping.method.';
    protected $searchable   = ['name'];
    protected $operationFor = 'Shipping Method';

    use Crud;

    public function validation($request)
    {
        return $request->validate([
            'name' => 'required',
        ]);
    }

}
