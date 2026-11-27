<div class="tab-pane fade" id="uses_restriction" role="tabpanel">
    <div class="row">
        <div class="col-lg-6 form-group">
            <label>@lang('Minimum Spend')</label>
            <div class="input-group">
                <input type="text" name="minimum_spend" class="form-control" value="{{ getAmount(old('minimum_spend', $coupon?->minimum_spend ?? 0)) }}" placeholder="@lang('Minimum spend amount to apply the coupon')" />
                <span class="input-group-text">{{ gs('cur_text') }}</span>
            </div>
        </div>
        <div class="col-lg-6 form-group">
            <label>@lang('Maximum Spend')</label>
            <div class="input-group">
                <input type="text" name="maximum_spend" class="form-control" value="{{ getAmount(old('maximum_spend', $coupon?->maximum_spend ?? 0)) }}" placeholder="@lang('Maximum spend amount to apply the coupon')" />
                <span class="input-group-text">{{ gs('cur_text') }}</span>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label>@lang('Allowed Categories')</label>
        <select name="categories_id[]" multiple class="form-control select2">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ isset($coupon) && $coupon->categories->contains($category->id) ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <small class="text-muted"><i class="las la-info"></i>@lang('If you leave it empty all categories will be allowed')</small>
    </div>

    <div class="form-group">
        <label>@lang('Allowed Products')</label>
        <select name="products_id[]" multiple class="form-control select2">
            @foreach ($products as $product)
                <option value="{{ $product->id }}" {{ isset($coupon) && $coupon->products->contains($product->id) ? 'selected' : '' }}>
                    {{ $product->name }}
                </option>
            @endforeach
        </select>
        <small class="text-muted"><i class="las la-info"></i>@lang('If you leave it empty all products will be allowed')</small>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label>@lang('Exclude Sale Items') </label>
                <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Yes')" data-off="@lang('No')" name="exclude_sale_items" @if (($coupon?->exclude_sale_items ?? false) == Status::YES) checked @endif>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>@lang('Exclude Offers') </label>
                <input type="checkbox" data-width="100%" data-height="50" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Yes')" data-off="@lang('No')" name="exclude_offers" @if (($coupon?->exclude_offers ?? false) == Status::YES) checked @endif>
            </div>
        </div>
    </div>
</div>
