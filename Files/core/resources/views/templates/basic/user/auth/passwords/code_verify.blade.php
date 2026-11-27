@extends('Template::layouts.frontend')
@section('content')
    <section class="my-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-7 col-xl-5">
                    <div class="d-flex justify-content-center">
                        <div class="verification-code-wrapper">
                            <div class="verification-area">
                                <h4 class="text-center border-bottom pb-2 mb-2">@lang('Verify Email Address')</h4>
                                <p class="verification-text mb-2">@lang('A 6 digit verification code sent to your email address') : {{ showEmailAddress($email) }}</p>

                                <form action="{{ route('user.password.verify.code') }}" method="POST" class="submit-form">
                                    @csrf
                                    <input type="hidden" name="email" value="{{ $email }}">

                                    @include('Template::partials.verification_code')

                                    <div class="form-group">
                                        <button type="submit" class="btn btn--base w-100">@lang('Submit')</button>
                                    </div>
                                    <div class="form-group">
                                        @lang('Please check including your Junk/Spam Folder. if not found, you can')
                                        <a href="{{ route('user.password.request') }}" class="text--base">@lang('Try to send again.')</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        (function($) {
            'use strict';
            $('.form-label').addClass('form--label');
        })(jQuery);
    </script>
@endpush
