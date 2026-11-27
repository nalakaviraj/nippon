@extends('Template::layouts.app')

@php
    $registerContent = getContent('register.content', true);
@endphp

@section('panel')
    @if (gs('registration'))
        <section class="account">
            <div class="account-thumb bg-img" data-background-image="{{ frontendImage('register', $registerContent?->data_values?->background_image ?? '', '890x750') }}">
                <div class="account-thumb__body">
                    <div class="account-thumb-heading">
                        <h2 class="account-thumb-heading__title">
                            {{ __($registerContent?->data_values?->title ?? '') }}
                        </h2>
                        <p class="account-thumb-heading__desc">
                            {{ __($registerContent?->data_values?->short_description ?? '') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="account-content">
                <div class="account-content__header">
                    <a href="{{ route('home') }}" class="account-logo">
                        <img src="{{ siteLogo('dark') }}" alt="@lang('image')">
                    </a>
                    <p class="account-info">
                        @lang('Already have an account?') <a href="{{ route('user.login') }}">@lang('Login')</a>
                    </p>
                </div>
                <div class="account-content__body">
                    <div class="account-card">
                        <div class="account-card__header">
                            <div class="account-card__headings">
                                <h3 class="account-card__title">
                                    @lang('Create an Account')
                                </h3>
                                <p class="account-card__desc">
                                    {{ __($registerContent?->data_values?->subtitle ?? '') }}
                                </p>
                            </div>
                            @include('Template::partials.social_login')
                        </div>
                        <div class="account-card__body">
                            <form class="account-form verify-gcaptcha disableSubmission" method="post" action="{{ route('user.register') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-sm-6 form-group">
                                        <label class="form--label">@lang('First Name')</label>
                                        <input class="form-control form--control" type="text" name="firstname" required>
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <label class="form--label">@lang('Last Name')</label>
                                        <input class="form-control form--control" type="text" name="lastname" required>
                                    </div>
                                    <div class="col-sm-12 form-group">
                                        <label class="form--label">@lang('Email')</label>
                                        <input class="form-control form--control checkUser" type="email" name="email" required>
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <label for="password" class="form--label">@lang('Password')</label>

                                        <div class="input-group input--group input--group-password">
                                            <input id="password" type="password" name="password" class="form-control form--control @if (gs('secure_password')) secure-password @endif" required>
                                            <button class="input-group-text input-group-btn">
                                                <i class="far fa-eye-slash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <label for="password_confirmation" class="form--label">@lang('Confirm Password')</label>
                                        <div class="input-group input--group input--group-password">
                                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control form--control" required>
                                            <button class="input-group-text input-group-btn">
                                                <i class="far fa-eye-slash"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <x-captcha path="Template::partials" :useGroup="true" />

                                    @if (gs('agree'))
                                        @php
                                            $policyPages = getContent('policy_pages.element', false, orderById: true);
                                        @endphp
                                        <div class="col-sm-12 form-group">
                                            <div class="form--check">
                                                <input type="checkbox" class="form-check-input" id="agree" @checked(old('agree')) name="agree" required>
                                                <label class="form-check-label" for="agree">
                                                    @lang('I agree with')</label>
                                                @foreach ($policyPages as $policy)
                                                    <a href="{{ route('policy.pages', $policy->slug) }}" target="_blank">
                                                        {{ __($policy?->data_values?->title) }}
                                                    </a>
                                                    @if (!$loop->last)
                                                        ,
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn--base w-100">
                                            @lang('Register')
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="modal fade" id="existModalCenter" tabindex="-1" role="dialog" aria-labelledby="existModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="existModalLongTitle">@lang('You are with us')</h5>
                        <span class="close" data-bs-dismiss="modal">
                            <i class="las la-times"></i>
                        </span>
                    </div>
                    <div class="modal-body">
                        <p class="text-center">@lang('You already have an account please Login ')</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark btn--sm" data-bs-dismiss="modal">@lang('Close')</button>
                        <a href="{{ route('user.login') }}" class="btn btn--base btn--sm">@lang('Login')</a>
                    </div>
                </div>
            </div>
        </div>
    @else
        @include('Template::partials.registration_disabled')
    @endif
@endsection

@if (gs('registration'))
    @if (gs('secure_password'))
        @push('script-lib')
            <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
        @endpush
    @endif

    @push('script')
        <script>
            "use strict";

            (function($) {
                $('.checkUser').on('focusout', function(e) {
                    var url = '{{ route('user.checkUser') }}';
                    var value = $(this).val();
                    var token = '{{ csrf_token() }}';

                    var data = {
                        email: value,
                        _token: token
                    }

                    $.post(url, data, function(response) {
                        if (response.data != false) {
                            $('#existModalCenter').modal('show');
                        }
                    });
                });
            })(jQuery);
        </script>
    @endpush
@endif

@push('style')
    <style>
        .input-popup p {
            color: white;
        }

        .close {
            cursor: pointer;
        }
    </style>
@endpush
