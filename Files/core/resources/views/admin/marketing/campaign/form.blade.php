@extends('admin.layouts.app')

@section('panel')
    <form method="POST" id="offer-form"
        action="{{ route('admin.marketing.campaign.save', isset($campaign) ? $campaign->id : null) }}"
        enctype="multipart/form-data">
        @csrf

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="row gy-4">
                            <div class="col-lg-12">
                                <label class="required">@lang('Campaign Name')</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $campaign?->name ?? '') }}" required>
                            </div>

                            <div class="col-lg-12">
                                <label>@lang('Description')</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description', $campaign?->description ?? '') }}</textarea>
                            </div>

                            <div class="col-lg-6">
                                <label class="required">@lang('Discount Type')</label>
                                <select name="discount_type" class="form-control" id="discountType">
                                    <option value="{{ Status::OFFER_FIXED }}" @selected(old('discount_type', $campaign?->discount_type ?? false) == Status::OFFER_FIXED)>@lang('Fixed')
                                    </option>
                                    <option value="{{ Status::OFFER_PERCENT }}" @selected(old('discount_type', $campaign?->discount_type ?? false) == Status::OFFER_PERCENT)>
                                        @lang('Percentage')</option>
                                </select>
                            </div>

                            <div class="col-lg-6">
                                <label class="required">@lang('Amount')</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="amount" class="form-control"
                                        value="{{ getAmount(old('amount', $campaign?->amount ?? 0)) }}" placeholder="0.00"
                                        required />
                                    <div class="input-group-text" id="amountSuffix">
                                        {{ old('discount_type', $campaign?->discount_type ?? '') == 1 ? '%' : gs('cur_text') }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <label>@lang('Start At')</label>
                                <input type="text" name="start_at" class="form-control"
                                    value="{{ old('start_at', $campaign?->start_at ?? null) }}">
                            </div>

                            <div class="col-lg-6">
                                <label>@lang('End At')</label>
                                <input type="text" name="end_at" class="form-control"
                                    value="{{ old('end_at', $campaign?->end_at ?? null) }}">
                            </div>

                            <div class="col-lg-12">
                                <label class="form-check">
                                    <input type="checkbox" name="show_on_section" value="1" class="form-check-input"
                                        @checked(old('show_on_section', $campaign?->show_on_section ?? null))>
                                    <span class="form-check-label">@lang('Show on section')</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>@lang('Image')</label>
                            <x-image-uploader class="w-100" name="image" :imagePath="getImageSrc('campaignBanner', $campaign->image ?? '')" :showSize=false
                                id="uploadCampaignImage" :required="false" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body row">
                <div class="form-group col-md-6">
                    <label>@lang('Categories')</label>
                    <select name="categories_id[]" class="form-control select2" multiple>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(in_array($category->id, old('categories_id', isset($campaign) ? $campaign?->categories->pluck('id')->toArray() : [])))>{{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-6">
                    <label>@lang('Products')</label>
                    <select name="products_id[]" class="form-control select2" multiple>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(in_array($product->id, old('products_id', isset($campaign) ? $campaign?->products->pluck('id')->toArray() : [])))>{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <button class="btn btn--primary w-100 mt-3 h-45" type="submit">@lang('Submit')</button>
    </form>
@endsection

@push('breadcrumb-plugins')
    <x-back route="{{ route('admin.marketing.campaign.index') }}" />
@endpush


@push('style-lib')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/daterangepicker.css') }}">
@endpush

@push('script-lib')
    <script src="{{ asset('assets/admin/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/daterangepicker.min.js') }}"></script>
@endpush

@push('script')
    <script>
        $(document).ready(function() {
            const $discountType = $('#discountType');
            const $amountSuffix = $('#amountSuffix');
            const currencyText = @php echo json_encode(gs('cur_text'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp;
            const startAtField = $('[name="start_at"]');
            const endAtField = $('[name="end_at"]');

            startAtField.daterangepicker({
                timePicker: true,
                singleDatePicker: true,
                drops: 'auto',
                locale: {
                    format: 'YYYY-MM-DD hh:mm A'
                }
            });

            endAtField.daterangepicker({
                timePicker: true,
                singleDatePicker: true,
                drops: 'auto',
                locale: {
                    format: 'YYYY-MM-DD hh:mm A'
                }
            });

            @if (isset($offer))
                let startDate = @php echo json_encode(showDateTime($offer->start_at ?? now(), 'Y-m-d h:i A'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp;
                let endDate = @php echo json_encode(showDateTime($offer->end_at ?? now(), 'Y-m-d h:i A'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp;

                startAtField.data('daterangepicker').setStartDate(startDate);
                startAtField.data('daterangepicker').setEndDate(startDate);
                endAtField.data('daterangepicker').setStartDate(endDate);
                endAtField.data('daterangepicker').setEndDate(endDate);
            @endif

            function updateSuffix() {
                if ($discountType.val() == 1) {
                    $amountSuffix.html('%');
                } else {
                    $amountSuffix.html(currencyText);
                }
            }

            $discountType.on('change', updateSuffix);
            updateSuffix();
        });
    </script>
@endpush
