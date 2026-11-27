@php
    $contactContent = getContent('contact.content', true);
    $footerContent = getContent('footer.content', true);
    $footerElement = getContent('footer.element', false, orderById: true);
    $socialIconElement = getContent('social_icon.element', false);
    $footerCategories = App\Models\Category::isParent()->orderBy('id', 'DESC')->limit(3)->get();
@endphp

<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <div class="row gy-4">
                <div class="col-xl-8">
                    <div class="footer-main">
                        <div class="footer-main__header">
                            <a class="footer-logo" href="{{ route('home') }}">
                                <img src="{{ siteLogo() }}" alt="@lang('logo')">
                            </a>
                            <p class="footer-desc">
                                {{ __($footerContent?->data_values?->short_description ?? '') }}
                            </p>
                        </div>
                        <div class="footer-main__body">
                            <div class="row gy-4">
                                <div class="col-sm-6 col-lg-3 col-xl-2.5">
                                    <div class="footer-item">
                                        <h3 class="footer-item__title h6">
                                            @lang('Quick Links')
                                        </h3>
                                        <ul class="footer-menu">
                                            <li class="footer-menu__item">
                                                <a class="footer-menu__link" href="{{ route('home') }}">
                                                    @lang('Home')
                                                </a>
                                            </li>
                                            <li class="footer-menu__item">
                                                <a class="footer-menu__link" href="{{ route('products') }}">
                                                    @lang('Shop')
                                                </a>
                                            </li>
                                            <li class="footer-menu__item">
                                                <a class="footer-menu__link" href="{{ route('contact') }}">
                                                    @lang('Contact')
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3 col-xl-2.5">
                                    <div class="footer-item">
                                        <h3 class="footer-item__title h6">
                                            @lang('Categories')
                                        </h3>
                                        <ul class="footer-menu">
                                            @foreach ($footerCategories as $category)
                                                <li class="footer-menu__item">
                                                    <a class="footer-menu__link"
                                                        href="{{ route('categories', $category->slug) }}">
                                                        {{ __($category?->name ?? '') }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3 col-xl-2.5">
                                    <div class="footer-item">
                                        <h3 class="footer-item__title h6">
                                            @lang('Policy Links')
                                        </h3>
                                        <ul class="footer-menu">
                                            @php
                                                $policyPages = getContent(
                                                    'policy_pages.element',
                                                    false,
                                                    orderById: true,
                                                );
                                            @endphp
                                            @foreach ($policyPages as $page)
                                                <li class="footer-menu__item">
                                                    <a class="footer-menu__link"
                                                        href="{{ route('policy.pages', $page->slug) }}">
                                                        {{ __($page?->data_values?->title ?? '') }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3 col-xl-4.5">
                                    <div class="footer-item">
                                        <h4 class="footer-item__title h6">
                                            @lang('Contact Info')
                                        </h4>
                                        <ul class="footer-contact-menu">
                                            <li class="footer-contact-menu__item">
                                                <div class="footer-contact-menu__icon">
                                                    <i class="las la-phone"></i>
                                                </div>
                                                <a class="footer-contact-menu__link"
                                                    href="tel:{{ $contactContent?->data_values?->number ?? '' }}">
                                                    {{ __($contactContent?->data_values?->number ?? '') }}
                                                </a>
                                            </li>
                                            <li class="footer-contact-menu__item">
                                                <div class="footer-contact-menu__icon">
                                                    <i class="las la-envelope"></i>
                                                </div>
                                                <a class="footer-contact-menu__link"
                                                    href="mailto:{{ $contactContent?->data_values?->email_address ?? '' }}">
                                                    {{ __($contactContent?->data_values?->email_address ?? '') }}
                                                </a>
                                            </li>
                                            <li class="footer-contact-menu__item">
                                                <div class="footer-contact-menu__icon">
                                                    <i class="las la-map-marker-alt"></i>
                                                </div>
                                                <p class="footer-contact-menu__link address">
                                                    {{ __($contactContent?->data_values?->address ?? '') }}
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="footer-subscribe">
                        <div class="footer-subscribe__header">
                            <h5 class="footer-subscribe__title">
                                {{ __($footerContent?->data_values?->subscriber_title ?? '') }}
                            </h5>
                            <p class="footer-subscribe__desc">
                                {{ __($footerContent?->data_values?->subscriber_desc ?? '') }}
                            </p>
                        </div>
                        <div class="footer-subscribe__body">
                            <form class="footer-subscribe-form" method="post" action="{{ route('subscribe') }}">
                                @csrf
                                <input class="form-control form--control" type="email" name="email"
                                    placeholder="Enter your email address">
                                <button class="btn btn--icon btn--base" type="submit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-send-icon lucide-send">
                                        <path
                                            d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z" />
                                        <path d="m21.854 2.147-10.94 10.939" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="footer-action">
                        <div class="footer-action__header">
                            <h6 class="footer-action__title">
                                @lang('Social & Language')
                            </h6>
                        </div>
                        <div class="footer-action__body">
                            <ul class="social-list">
                                <li class="social-list__item">
                                    <a class="social-list__link" href="https://facebook.com" target="_blank">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li class="social-list__item">
                                    <a class="social-list__link" href="https://x.com" target="_blank">
                                        <i class="fa-brands fa-x-twitter"></i>
                                    </a>
                                </li>
                                <li class="social-list__item">
                                    <a class="social-list__link" href="https://linkedin.com" target="_blank">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                </li>
                                <li class="social-list__item">
                                    <a class="social-list__link" href="https://pinterest.com" target="_blank">
                                        <i class="fab fa-pinterest-p"></i>
                                    </a>
                                </li>
                            </ul>
                            @if (gs('multi_language'))
                                @include('Template::partials.dropdown-lang')
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="footer-copyright">
                @lang('Copyright') &copy; {{ date('Y') }} <a
                    href="{{ route('home') }}">{{ __(gs('site_name')) }}</a>@lang(', Inc. All Rights Reserved')
            </p>
            <ul class="footer-payment">
                @foreach ($footerElement as $footer)
                    <li class="footer-payment__item">
                        <img class="footer-payment__logo"
                            src="{{ frontendImage('footer', $footer?->data_values?->image ?? '', '60x40') }}"
                            alt="@lang('image')">
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</footer>

@push('script')
    <script>
        'use strict';
        $(function() {
            $('.footer-subscribe-form').on('submit', function(event) {
                event.preventDefault();
                var email = $('.footer-subscribe-form').find('[name="email"]').val();
                if (!email) {
                    notify('error', `@lang('The email field is required')`);
                } else {
                    $.ajax({
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        },
                        url: "{{ route('subscribe') }}",
                        method: "POST",
                        data: {
                            email: email
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                notify('success', response.message);
                            } else {
                                var msg = response.message;
                                if (Array.isArray(msg)) {
                                    msg = msg.join('<br>');
                                }
                                notify('error', msg || `@lang('Something went wrong')`);
                            }
                            $('.footer-subscribe-form').find('[name="email"]').val('');
                        },
                        error: function() {
                            notify('error', `@lang('Something went wrong')`);
                        }
                    });
                }
            });
        })
    </script>
@endpush
