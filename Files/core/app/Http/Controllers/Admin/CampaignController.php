<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function __construct()
    {
        view()->composer('admin.marketing.campaign.form', function ($view) {
            $view->with([
                'categories' => Category::active()->get(),
                'products'   => Product::active()->get(),
            ]);
        });
    }

    public function index()
    {
        $pageTitle = 'Campaigns';
        $campaigns = Campaign::searchable(['name'])->withCount('products')->dateFilter()->paginate(getPaginate());
        return view('admin.marketing.campaign.index', compact('pageTitle', 'campaigns'));
    }

    public function create()
    {
        $pageTitle = 'Create New Offer';
        return view('admin.marketing.campaign.form', compact('pageTitle'));
    }

    public function edit($id)
    {
        $campaign = Campaign::findOrFail($id);
        $pageTitle = 'Edit campaign - ' . $campaign->name;
        return view('admin.marketing.campaign.form', compact('pageTitle', 'campaign'));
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
            'show_on_section'     => 'boolean'
        ]);

        $campaign                      = $id ? Campaign::findOrFail($id) : new Campaign();
        $campaign->name                = $request->name;
        $campaign->description         = $request->description;
        $campaign->discount_type       = $request->discount_type;
        $campaign->amount              = $request->amount;
        $campaign->start_at            = Carbon::parse($request->start_at);
        $campaign->end_at              = Carbon::parse($request->end_at);
        $campaign->show_on_section    = $request->show_on_section ?? 0;

        if ($request->hasFile('image')) {
            try {
                $filename = fileUploader($request->image, getFilePath('campaignBanner'));
                $campaign->image = $filename;
            } catch (\Exception $exp) {
                $notify[] = ['errors', 'Image could not be uploaded'];
                return back()->withNotify($notify);
            }
        }

        $campaign->save();

        $campaign->categories()->sync($request->input('categories_id', []));
        $campaign->products()->sync($request->input('products_id', []));

        $notify[] = ['success', $id ? 'Campaign updated successfully' : 'Campaign created successfully'];

        return to_route('admin.marketing.campaign.index')->withNotify($notify);
    }

    public function status(Request $request, $id)
    {
        return Campaign::changeStatus($id);
    }
}
