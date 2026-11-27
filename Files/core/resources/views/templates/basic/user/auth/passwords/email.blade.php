@extends('Template::layouts.frontend')
@section('content')
    <div class="my-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-8 col-xl-6 col-xxl-5">
                    <div class="card custom--card">
                        <div class="card-body">
                            <p class="mb-3">@lang('To recover your account please provide your email or username to find your account.')</p>
                            <form method="POST" action="{{ route('user.password.email') }}" class="verify-gcaptcha">
                                @csrf
                                <div class="form-group">
                                    <label class="form--label">@lang('Email or Username')</label>
                                    <input type="text" class="form-control form--control" name="value"
                                        value="{{ old('value') }}" required autofocus="off">
                                </div>
                                <x-captcha path="Template::partials" :useFormGroup="true" />
                                <button type="submit" class="btn btn--base w-100 mt-3">@lang('Submit')</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
