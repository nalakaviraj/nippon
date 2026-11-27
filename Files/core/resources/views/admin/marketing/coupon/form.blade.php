@extends('admin.layouts.app')

@section('panel')
    <form method="POST" id="coupon-form" action="{{ route('admin.marketing.coupon.save', isset($coupon) ? $coupon->id : null) }}">
        @csrf

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-lg-6">
                        <label for="name">@lang('Name')</label>
                        <input type="text" class="form-control" name="name" placeholder="@lang('Input a name for simply memoization')" value="{{ old('name',  $coupon?->name  ?? '') }}" />
                    </div>
                    <div class="form-group col-lg-6">
                        <label for="code">@lang('Coupon Code')</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="code" required placeholder="@lang('Enter the coupon code')" value="{{ old('code',  $coupon?->code  ?? '') }}" />
                            <button type="button" class="input-group-text generateBtn">@lang('Generate')</button>
                        </div>
                    </div>

                    <div class="form-group col-lg-12">
                        <label for="code">@lang('Description')(@lang('Optional'))</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="@lang('Enter an optional description')">{{ old('description',  $coupon?->description  ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.marketing.coupon.tab')

        <button class="btn w-100 btn--primary mt-3 h-45" type="submit">@lang('Submit')</button>
    </form>
@endsection

@push('breadcrumb-plugins')
    <x-back route="{{route('admin.marketing.coupon.index')}}" />
@endpush

@push('script')
    <script>
        'use strict';

        (function($) {
            $(document).ready(function () {
                const hash = window.location.hash;

                if (hash) {
                    const tabLink = $(`#couponRestrictionTabs .nav-link[href="${hash}"]`);
                    if (tabLink.length) {
                        const form = $('#coupon-form');
                        form.find('input[name="redirect_tab"]').val(hash).length || form.append(`<input type="hidden" name="redirect_tab" value="${hash}" />`);

                        const tabInstance = new bootstrap.Tab(tabLink[0]);
                        tabInstance.show();
                    }
                }

                const generateCouponCode = () => {
                let   couponCode = '';
                const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

                for (let i = 0; i < 6; i++) {
                    couponCode += characters.charAt(Math.floor(Math.random() * characters.length));
                }

                $('[name="code"]').val(couponCode);
            }

                $('.generateBtn').on('click', generateCouponCode);

                $('#couponRestrictionTabs .nav-link').on('shown.bs.tab', function (e) {
                    const theTarget = $(e.target).attr('href');
                    const form = $(this).closest('form');
                    form.find('input[name="redirect_tab"]').val(theTarget).length || form.append(`<input type="hidden" name="redirect_tab" value="${theTarget}" />`);
                    history.replaceState(null, null, theTarget);
                });
            });
        })(jQuery);
    </script>
@endpush
