<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function __construct()
    {
        view()->composer('admin.marketing.coupon.form', function ($view) {
            $view->with([
                'categories' => Category::active()->get(),
                'products'   => Product::active()->get(),
            ]);
        });
    }

    public function index()
    {
        $pageTitle = 'Coupons';

        $coupons = Coupon::searchable(['name'])->dateFilter()->paginate(getPaginate());

        return view('admin.marketing.coupon.index', compact('pageTitle', 'coupons'));
    }

    public function create()
    {
        $pageTitle = 'Create New Coupon';
        return view('admin.marketing.coupon.form', compact('pageTitle'));
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        $pageTitle = 'Edit Coupon - ' . $coupon->name;
        return view('admin.marketing.coupon.form', compact('pageTitle', 'coupon'));
    }

    public function save(Request $request, $id = null)
    {
        $request->validate([
            'name'          => 'nullable|max:255',
            'code'          => 'required|max:40|unique:coupons,code,' . $id,
            'description'   => 'nullable|max:255',
            'discount_type' => 'required|in:1,2,3',
            'amount'        => [
                'required',
                'gt:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->discount_type == \App\Constants\Status::COUPON_DISCOUNT_PERCENT && $value > 100) {
                        $fail(__('Percentage discount cannot be more than 100%'));
                    }
                },
            ],
            'expiry_date'        => 'nullable|date|after:today',
            'limit_per_coupon'   => 'nullable|gte:0',
            'limit_per_customer' => 'nullable|gte:0',
            'minimum_spend'      => 'nullable',
            'maximum_spend'      => 'nullable',
            'max_discount'       => 'nullable|min:0',
            'exclude_sale_items' => 'nullable',
            'exclude_offers'     => 'nullable',
        ]);

        if ($id) {
            $coupon = Coupon::findOrFail($id);
        } else {
            $coupon = new Coupon();
        }

        $coupon->name               = $request->name;
        $coupon->code               = $request->code;
        $coupon->description        = $request->description;
        $coupon->discount_type      = $request->discount_type;
        $coupon->amount             = $request->amount;
        $coupon->expiry_date        = $request->expiry_date;
        $coupon->limit_per_coupon   = $request->limit_per_coupon;
        $coupon->limit_per_customer = $request->limit_per_customer;
        $coupon->minimum_spend      = $request->minimum_spend;
        $coupon->maximum_spend      = $request->maximum_spend;
        $coupon->max_discount       = $request->discount_type == \App\Constants\Status::COUPON_DISCOUNT_PERCENT
            ? $request->max_discount
            : 0;
        $coupon->exclude_offers     = $request->has('exclude_offers');
        $coupon->exclude_sale_items = $request->has('exclude_sale_items');

        $coupon->save();

        $coupon->categories()->sync($request->input('categories_id', []));
        $coupon->products()->sync($request->input('products_id', []));

        $message = $id ? 'Coupon updated successfully' : 'Coupon created successfully';
        $notify[] = ['success', $message];

        return backToTab('#uses-limit', $notify);
    }

    public function status(Request $request, $id)
    {
        return Coupon::changeStatus($id);
    }
}
