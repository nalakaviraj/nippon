<div class="shipping-method-wrapper">
    @foreach ($shippingRates as $shippingRate)
        <div class="form-check form--radio flex-grow-1">
            <label class="form-check-label" for="shippingRadio_{{ $shippingRate->id }}">
                <input data-amount="{{ getAmount($shippingRate->amount) }}" id="shippingRadio_{{ $shippingRate->id }}" class="form-check-input" type="radio" value="{{ $shippingRate->id }}" name="shipping_rate_id">
                <div class="shipping-content">
                    <div class="shipping-content__left">
                        <h5 class="title mb-2">{{ __($shippingRate->method->name) }}</h5>
                        <span>{{ __('Delivery in') }} {{ $shippingRate->expected_delivery_days }} {{ __('days') }}</span>
                    </div>
                    <div class="shipping-content__right">
                        <h5 class="amount mb-0">{{ showAmount($shippingRate->amount) }}</h5>
                    </div>
                </div>
            </label>
        </div>
    @endforeach
</div>
