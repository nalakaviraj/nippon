<div class="social-auth mb-3">
    @if (gs('socialite_credentials')->google->status == Status::ENABLE)
        <a class="social-auth__btn" href="{{ route('user.social.login', 'google') }}">
            <img src="{{ asset(activeTemplate(true) . 'images/thumbs/google-logo.png') }}" alt="@lang('google')">
            <span class="text">
                @lang('Google')
            </span>
        </a>
    @endif

    @if (gs('socialite_credentials')->facebook->status == Status::ENABLE)
        <a class="social-auth__btn" href="{{ route('user.social.login', 'facebook') }}">
            <img src="{{ asset(activeTemplate(true) . 'images/thumbs/facebook.png') }}" alt="@lang('facebook')">
            <span class="text">
                @lang('Facebook')
            </span>
        </a>
    @endif
</div>

@if (gs('socialite_credentials')->linkedin->status ||
        gs('socialite_credentials')->facebook->status == Status::ENABLE ||
        gs('socialite_credentials')->google->status == Status::ENABLE)
    <div class="account-divider">
        <span>@lang('Or')</span>
    </div>
@endif
