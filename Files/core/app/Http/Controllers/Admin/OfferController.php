<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function __construct()
    {
        view()->composer('admin.marketing.offer.form', function ($view) {
            $view->with([
                'categories' => Category::active()->get(),
                'products'   => Product::active()->get(),
            ]);
        });
    }

    public function index()
    {
        $pageTitle = 'Offers';
        $offers = Offer::searchable(['name'])->withCount('products')->dateFilter()->paginate(getPaginate());

        return view('admin.marketing.offer.index', compact('pageTitle', 'offers'));
    }

    public function create()
    {
        $pageTitle = 'Create New Offer';
        return view('admin.marketing.offer.form', compact('pageTitle'));
    }

    public function edit($id)
    {
        $offer = Offer::findOrFail($id);
        $pageTitle = 'Edit Offer - ' . $offer->name;
        return view('admin.marketing.offer.form', compact('pageTitle', 'offer'));
    }

    public function save(Request $request, $id = null)
    {
        $request->validate([
            'name'          => 'required|max:255',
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
            'start_at'            => 'nullable|date',
            'end_at'              => 'nullable|date|after_or_equal:start_at',
            'priority'            => 'required|integer|min:1',
            'apply_once_per_cart' => 'boolean',
            'show_on_section'     => 'boolean'
        ]);
        
        $offer                      = $id ? Offer::findOrFail($id) : new Offer();
        $offer->name                = $request->name;
        $offer->description         = $request->description;
        $offer->discount_type       = $request->discount_type;
        $offer->amount              = $request->amount;
        $offer->start_at            = Carbon::parse($request->start_at);
        $offer->end_at              = Carbon::parse($request->end_at);
        $offer->priority            = $request->priority;
        $offer->apply_once_per_cart = $request->apply_once_per_cart ?? 0;
        $offer->show_on_section    = $request->show_on_section ?? 0;

        if ($request->hasFile('image')) {
            try {
                $filename = fileUploader($request->image,getFilePath('offerBanner'));
                $offer->image = $filename;
            } catch (\Exception $exp) {
                $notify[] = ['errors', 'Image could not be uploaded'];
                return back()->withNotify($notify);
            }
        }

        $offer->save();

        $offer->categories()->sync($request->input('categories_id', []));
        $offer->products()->sync($request->input('products_id', []));

        $notify[] = ['success', $id ? 'Offer updated successfully' : 'Offer created successfully'];

        return to_route('admin.marketing.offer.index')->withNotify($notify);
    }

    public function status(Request $request, $id)
    {
        return Offer::changeStatus($id);
    }
}
