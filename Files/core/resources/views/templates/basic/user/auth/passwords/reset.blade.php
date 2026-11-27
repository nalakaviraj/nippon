@extends('Template::layouts.frontend')
@section('content')
    <section class="my-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-7 col-xl-5">
                    <div class="card custom--card">
                        <div class="card-body">
                            <div class="mb-4">
                                <p>@lang('Your account is verified successfully. Now you can change your password. Please enter a strong password and don\'t share it with anyone.')</p>
                            </div>
                            <form method="POST" action="{{ route('user.password.update') }}">
                                @csrf
                                <input type="hidden" name="email" value="{{ $email }}">
                                <input type="hidden" name="token" value="{{ $token }}">
                                <div class="form-group">
                                    <label class="form--label required">@lang('Password')</label>
                                    <div class="input-group input--group input--group-password">
                                        <input id="password"
                                            class="form-control form--control @if (gs('secure_password')) secure-password @endif"
                                            type="password" name="password" placeholder="@lang('Password')" required>
                                        <span class="input-group-text input-group-btn toggle-password fas fa-eye-slash"
                                            id="#password"></span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form--label required">@lang('Confirm password')</label>
                                    <div class="input-group input--group input--group-password">
                                        <input id="password_confirmation" class="form-control form--control" type="password"
                                            name="password_confirmation" placeholder="@lang('Confirm password')" required>
                                        <span class="input-group-text input-group-btn toggle-password fas fa-eye-slash"
                                            id="#password_confirmation"></span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn--base w-100"> @lang('Submit')</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@if (gs('secure_password'))
    @push('script-lib')
        <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
    @endpush
@endif

@push('style')
    <style>
        .input-popup p {
            color: white;
        }

        .input--group .input-group-text {
            height: unset !important;
            display: flex;
        }
    </style>
@endpush
