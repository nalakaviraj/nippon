@extends('Template::layouts.frontend')
@section('panel')
    @php
        $loginContent = getContent('login.content', true);
    @endphp

    <section class="account">
        <div class="account-thumb bg-img" data-background-image="{{ frontendImage('login', $loginContent?->data_values?->background_image ?? '', '890x750') }}">
            <div class="account-thumb__body">
                <div class="account-thumb-heading">
                    <h2 class="account-thumb-heading__title">
                        {{ __($loginContent?->data_values?->title ?? '') }}
                    </h2>
                    <p class="account-thumb-heading__desc">
                        {{ __($loginContent?->data_values?->short_description ?? '') }}
                    </p>
                </div>
            </div>
        </div>
        <div class="account-content">
            <div class="account-content__header">
                <a href="{{ route('home') }}" class="account-logo">
                    <img src="{{ siteLogo('dark') }}" alt="@lang('image')">
                </a>
                @if (gs('registration'))
                    <p class="account-info">
                        @lang('Don\'t have an account?') <a href="{{ route('user.register') }}">@lang('Register')</a>
                    </p>
                @endif
            </div>
            <div class="account-content__body">
                <div class="account-card">
                    <div class="account-card__header">
                        <div class="account-card__headings">
                            <h3 class="account-card__title">
                                @lang('Account Login')
                            </h3>
                            <p class="account-card__desc">
                                {{ __($loginContent?->data_values?->subtitle ?? '') }}
                            </p>
                        </div>
                        @include('Template::partials.social_login')
                    </div>
                    <div class="account-card__body">
                        <form class="account-form verify-gcaptcha" method="post" action="{{ route('user.login') }}">
                            @csrf
                            <div class="row">
                                <div class="col-sm-12 form-group">
                                    <label class="form--label">@lang('Username')</label>
                                    <input class="form-control form--control" type="text" name="username" value="{{ old('username') }}" required>
                                </div>
                                <div class="col-sm-12 form-group">
                                    <label for="password" class="form--label">@lang('Password')</label>

                                    <div class="input-group input--group input--group-password">
                                        <input id="password" type="password" name="password" class="form-control form--control" required>
                                        <button class="input-group-text input-group-btn">
                                            <i class="far fa-eye-slash"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-sm-12 form-group">
                                    <div class="account-form__extra">
                                        <div class="form--check gradient">
                                            <input class="form-check-input" type="checkbox" id="remember-me" @checked(old('remember'))>
                                            <label class="form-check-label" for="remember-me">@lang('Remember me')</label>
                                        </div>

                                        <a href="{{ route('user.password.request') }}" class="account-form__forgot-link">@lang('Forget password?')</a>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <x-captcha />
                                    <button type="submit" class="btn btn--base w-100">
                                        @lang('Login')
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
