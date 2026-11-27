<div class="tab-pane fade" id="uses-limit" role="tabpanel">
    <div class="form-group">
        <label>@lang('Usage Limit Per Coupon')</label>
        <input type="number" step="1" name="limit_per_coupon" value="{{ old('limit_per_coupon', $coupon?->limit_per_coupon ?? '') }}" class="form-control" placeholder="@lang('Unlimited Uses')" />
    </div>
    <div class="form-group mt-2">
        <label>@lang('Uses Limit Per Customer')</label>
        <input type="number" step="0.01" name="limit_per_customer" value="{{ old('limit_per_customer', $coupon?->limit_per_customer ?? '') }}" class="form-control" placeholder="@lang('Unlimited Usage')" />
    </div>
</div>
