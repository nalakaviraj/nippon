<div class="tab-pane fade show active" id="general" role="tabpanel">
    <div class="form-group">
        <label>@lang('Discount Type')</label>
        <select name="discount_type" class="form-control">
            <option @selected(Status::COUPON_DISCOUNT_PERCENT == ($coupon?->discount_type ?? false)) value="{{ Status::COUPON_DISCOUNT_PERCENT }}">@lang('Percent')
            </option>
            <option @selected(Status::COUPON_DISCOUNT_FIXED_CART == ($coupon?->discount_type ?? false)) value="{{ Status::COUPON_DISCOUNT_FIXED_CART }}">
                @lang('Fixed Cart')</option>
            <option @selected(Status::COUPON_DISCOUNT_FIXED_PRODUCT == ($coupon?->discount_type ?? false)) value="{{ Status::COUPON_DISCOUNT_FIXED_PRODUCT }}">
                @lang('Fixed Product')</option>
        </select>
    </div>
    <div class="form-group">
        <label>@lang('Amount')</label>
        <div class="input-group">
            <input
                type="number"
                name="amount"
                step="0.01"
                class="form-control"
                value="{{ getAmount(old('amount',  $coupon?->amount  ?? 0)) }}"
                placeholder="@lang('0.00')"
            />
            <div class="input-group-text" id="amountSymbol">
                {{ ($coupon?->discount_type ?? '') == Status::COUPON_DISCOUNT_PERCENT ? '%' : gs('cur_text') }}
            </div>
        </div>
    </div>
    <div class="form-group">
        <label>@lang('Maximum Discount')</label>
        <div class="input-group">
            <input
                type="number"
                name="max_discount"
                step="0.01"
                class="form-control"
                value="{{ getAmount(old('max_discount',  $coupon?->max_discount  ?? 0)) }}"
                placeholder="@lang('0.00')"
            />
            <div class="input-group-text" id="amountSymbol1">
                {{ gs('cur_text') }}
            </div>
        </div>
    </div>
    <div class="form-group">
        <label>@lang('Expiry Date')</label>
        <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date',  $coupon?->expiry_date  ?? '') }}" />
    </div>
</div>

@pushOnce('script')
<script>
    'use strict';
    (function($) {
        const percentVal = '1';
        const currencySymbol = @php echo json_encode(gs('cur_text'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp;
        const $amountSymbol = $('#amountSymbol');

        $(`[name="discount_type"]`).on('change', function() {
            const discountType = $(this).val();
            $amountSymbol.text(discountType === percentVal ? '%' : currencySymbol);
        });
    })(jQuery);
</script>
@endPushOnce
