<form action="{{ route('checkout.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form--label">@lang('First Name')</label>
                <input type="text" class="form-control form--control" value="{{ old('firstname') }}" name="firstname"
                    required />
            </div>
        </div>

        <div class="col-lg-6">
            <div class="form-group">
                <label class="form--label">@lang('Last Name')</label>
                <input type="text" class="form-control form--control" value="{{ old('lastname') }}" name="lastname"
                    required />
            </div>
        </div>

        <div class="col-lg-6">
            <div class="form-group">
                <label class="form--label">@lang('Email')</label>
                <input type="email" class="form-control form--control" value="{{ old('email') }}" name="email"
                    required />
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="form--label">@lang('Country')</label>
                <select name="country" class="form-control form--control select2 custom--select2" required>
                    @foreach ($countries as $key => $country)
                        <option data-mobile_code="{{ $country->dial_code }}" value="{{ $country->country }}"
                            data-code="{{ $key }}">
                            {{ __($country->country) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="form--label">@lang('Mobile')</label>
                <div class="input-group input--group">
                    <span class="input-group-text mobile-code"></span>
                    <input type="hidden" name="mobile_code">
                    <input type="hidden" name="country_code">
                    <input type="number" name="mobile" value="{{ old('mobile') }}"
                        class="form-control form-control form--control checkUser" required>
                </div>
                <small class="text--danger mobileExist"></small>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="form--label">@lang('City')</label>
                <input type="text" value="{{ old('city') }}" class="form-control form--control" name="city">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="form--label">@lang('Zip Code')</label>
                <input type="text" value="{{ old('zip') }}" class="form-control form--control" name="zip">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="form--label">@lang('State')</label>
                <input type="text" value="{{ old('state') }}" class="form-control form--control" name="state">
            </div>
        </div>

        {{-- shipping --}}
        <div class="form-group">
            <label class="form--label" for="shipping_zone_id">@lang('Shipping Zone')</label>
            <select class="form-control form--control select2" data-minimum-results-for-search="-1"
                name="shipping_zone_id" id="shipping_zone_id">
                <option value="">@lang('Select a shipping zone')</option>
                @foreach ($shippingZones as $shippingZone)
                    <option value="{{ $shippingZone->id }}">{{ $shippingZone->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-12">
            <div class="form-group">
                <label class="form--label">@lang('Address')</label>
                <textarea class="form-control form--control" name="address" rows="4">{{ old('address') }}</textarea>
            </div>
        </div>


        <div class="render-shipping-zones"></div>

        <div class="col-12 mt-2">
            <button type="submit" class="btn btn--base w-100">@lang('Place Order')</button>
        </div>
    </div>
</form>
