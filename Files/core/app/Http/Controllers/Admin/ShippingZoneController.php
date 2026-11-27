<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingZone;
use App\Traits\Crud;

class ShippingZoneController extends Controller
{
    protected $title        = 'Manage Shipping Zone';
    protected $model        = ShippingZone::class;
    protected $view         = 'admin.shipping.zone.';
    protected $searchable   = ['name'];
    protected $operationFor = 'Shipping Zone';

    use Crud;

    public function validation($request)
    {
        return $request->validate([
            'name' => 'required',
        ]);
    }
    
}
