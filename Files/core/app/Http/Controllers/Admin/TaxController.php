<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tax;
use App\Traits\Crud;

class TaxController extends Controller
{
    protected $title        = 'Manage Tax';
    protected $model        = Tax::class;
    protected $view         = 'admin.tax.';
    protected $searchable   = ['name'];
    protected $operationFor = 'Tax';

    use Crud;

    public function validation($request)
    {
        return $request->validate([
            'name' => 'required',
            'rate' => 'required|numeric|min:0|max:100',
        ]);
    }
}
