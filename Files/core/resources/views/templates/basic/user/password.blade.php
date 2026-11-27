@extends('Template::layouts.master')
@section('content')
    <div class="card custom--card">
        <div class="card-header">
            <h5 class="card-title">
                {{ __($pageTitle) }}
            </h5>
        </div>
        <div class="card-body">
            <form method="post">
                @csrf
                <div class="form-group">
                    <label class="form--label required">@lang('Current Password')</label>
                    <div class="input-group input--group input--group-password">
                        <input id="current_password" class="form-control form--control" type="password"
                            name="current_password" required>
                        <span class="input-group-text input-group-btn toggle-password fas fa-eye-slash"
                            id="#current_password"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form--label required">@lang('Password')</label>
                    <div class="input-group input--group input--group-password">
                        <input id="password"
                            class="form-control form--control @if (gs('secure_password')) secure-password @endif"
                            type="password" name="password" required>
                        <span class="input-group-text input-group-btn toggle-password fas fa-eye-slash"
                            id="#password"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form--label required">@lang('Confirm Password')</label>
                    <div class="input-group input--group input--group-password">
                        <input id="password_confirmation" class="form-control form--control" type="password"
                            name="password_confirmation" required>
                        <span class="input-group-text input-group-btn toggle-password fas fa-eye-slash"
                            id="#password_confirmation"></span>
                    </div>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn--base w-100">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@if (gs('secure_password'))
    @push('script-lib')
        <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
    @endpush
@endif

@push('style')
    <style>
        .input-popup p {
            color: #fff;
        }
    </style>
@endpush
