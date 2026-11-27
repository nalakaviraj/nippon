<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockUnit;
use App\Traits\Crud;

class StockUnitController extends Controller
{
    protected $title        = 'Manage Stock Unit';
    protected $model        = StockUnit::class;
    protected $view         = 'admin.stock_unit.';
    protected $searchable   = ['name'];
    protected $operationFor = 'Stock Unit';

    use Crud;

    public function validation($request)
    {
        return $request->validate([
            'name' => 'required',
        ]);
    }
}
