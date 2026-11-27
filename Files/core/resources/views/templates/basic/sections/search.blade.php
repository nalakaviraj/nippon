@php
    $vehicleFilterOptions = $vehicleFilterOptions ?? [
        'years' => collect(),
        'brands' => collect(),
        'models' => collect(),
        'engines' => collect(),
        'engine_types' => collect(),
    ];
@endphp

<section class="search my-60">
    <div class="container">
        <form class="search-form" action="{{ route('products') }}">
            <div class="search-form__field">
                <select class="form-select form--select select2" name="vehicle_year">
                    <option data-display="@lang('Select Year')" value="">@lang('Select Year')</option>
                    @foreach ($vehicleFilterOptions['years'] as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="search-form__field">
                <select class="form-select form--select select2" name="brand_select">
                    <option data-display="@lang('Select Brand')" value="">@lang('Select Brand')</option>
                    @foreach ($vehicleFilterOptions['brands'] as $id => $name)
                        <option value="{{ $id }}">{{ __($name) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="search-form__field">
                <select class="form-select form--select select2" name="vehicle_model">
                    <option data-display="@lang('Car Model')" value="">@lang('Car Model')</option>
                    @foreach ($vehicleFilterOptions['models'] as $model)
                        <option value="{{ $model }}">{{ $model }}</option>
                    @endforeach
                </select>
            </div>
            <div class="search-form__field">
                <select class="form-select form--select select2" name="vehicle_engine">
                    <option data-display="@lang('Select Engine')" value="">@lang('Select Engine')</option>
                    @foreach ($vehicleFilterOptions['engines'] as $engine)
                        <option value="{{ $engine }}">{{ $engine }}</option>
                    @endforeach
                </select>
            </div>
            <div class="search-form__field">
                <select class="form-select form--select select2" name="vehicle_engine_type">
                    <option data-display="@lang('Engine Type')" value="">@lang('Engine Type')</option>
                    @foreach ($vehicleFilterOptions['engine_types'] as $engineType)
                        <option value="{{ $engineType }}">{{ $engineType }}</option>
                    @endforeach
                </select>
            </div>
            <div class="search-form__field">
                <button class="w-100 btn btn--base" type="submit">
                    @lang('Find Now')
                </button>
            </div>
        </form>
    </div>
</section>
