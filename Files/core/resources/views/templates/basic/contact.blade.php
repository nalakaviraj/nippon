@extends('Template::layouts.frontend')
@section('content')
    @php
        $contactContent = getContent('contact.content', true);
        $contactElement = getContent('contact.element', false, orderById: true);
    @endphp

    <section class="contact my-120">
        <div class="container">
            <div class="row gy-4 mb-60">
                <div class="col-md-6 col-lg-4">
                    <div class="contact-info">
                        <div class="contact-info__icon">
                            <img src="{{ frontendImage('contact', $contactContent?->data_values?->mail_image ?? '', '35x35') }}" alt="@lang('image')">
                        </div>
                        <h4 class="contact-info__title h5">{{ __($contactContent?->data_values?->email_title ?? '') }}</h4>
                        <p class="contact-info__desc">{{ __($contactContent?->data_values?->email_desc ?? '') }}</p>
                        <a class="contact-info__link" href="mailto:{{ $contactContent?->data_values?->email_address ?? '#' }}">
                            {{ __($contactContent?->data_values?->email_address ?? '') }}
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-move-right-icon lucide-move-right">
                                <path d="M18 8L22 12L18 16" />
                                <path d="M2 12H22" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="contact-info">
                        <div class="contact-info__icon">
                            <img src="{{ frontendImage('contact', $contactContent?->data_values?->phone_image ?? '', '35x35') }}" alt="@lang('image')">
                        </div>
                        <h4 class="contact-info__title h5">{{ __($contactContent?->data_values?->number_title ?? '') }}</h4>
                        <p class="contact-info__title">{{ __($contactContent?->data_values?->number_desc ?? '') }}</p>
                        <a class="contact-info__link" href="tel:{{ $contactContent?->data_values?->number ?? 0 }}">
                            {{ __($contactContent?->data_values?->number ?? 0) }}
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-move-right-icon lucide-move-right">
                                <path d="M18 8L22 12L18 16" />
                                <path d="M2 12H22" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="contact-info">
                        <div class="contact-info__icon">
                            <img src="{{ frontendImage('contact', $contactContent?->data_values?->address_image ?? '', '35x35') }}" alt="@lang('image')">
                        </div>
                        <h4 class="contact-info__title h5">{{ __($contactContent?->data_values?->address_title ?? '') }}
                        </h4>
                        <p class="contact-info__desc">{{ __($contactContent?->data_values?->address_desc ?? '') }}</p>
                        <a class="contact-info__link" href="javascript:void(0)">
                            {{ __($contactContent?->data_values?->address ?? '') }}
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right-icon lucide-arrow-up-right">
                                <path d="M7 7h10v10" />
                                <path d="M7 17 17 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row gy-4">
                <div class="col-lg-6">
                    <div class="section-heading style-left">
                        <span class="section-heading__tagline">
                            {{ __($contactContent?->data_values?->title ?? '') }}
                        </span>
                        <h2 class="section-heading__title">
                            {{ __($contactContent?->data_values?->heading ?? '') }}
                        </h2>
                        <p class="section-heading__desc">
                            {{ __($contactContent?->data_values?->subheading ?? '') }}
                        </p>
                    </div>
                    <img class="contact-thumb" src="{{ frontendImage('contact', $contactContent?->data_values?->thumb_image ?? '', '635x390') }}" alt="@lang('image')">
                </div>
                <div class="col-lg-6">
                    <form class="contact-form verify-gcaptcha" method="post">
                        @csrf
                        <div class="contact-form__body">
                            <div class="row">
                                <div class="col-lg-6 form-group">
                                    <label for="name" class="form--label required">@lang('Name')</label>
                                    <input class="form-control form-control--lg form--control" name="name" type="text" id="name" required>
                                </div>
                                <div class="col-lg-6 form-group">
                                    <label for="email" class="form--label required">@lang('Email')</label>
                                    <input class="form-control form-control--lg form--control" name="email" type="text" id="email" required>
                                </div>
                                <div class="col-sm-12 form-group">
                                    <label for="name" class="form--label required">@lang('Subject')</label>
                                    <input class="form-control form-control--lg form--control" name="subject" type="text" id="subject" required>
                                </div>
                                <div class="col-sm-12 form-group">
                                    <label for="message" class="form--label required">@lang('Message')</label>
                                    <textarea class="form-control form-control--lg form--control" id="message" name="message" required></textarea>
                                </div>
                                <x-captcha />
                                <div class="col-sm-12">
                                    <button class="w-100 btn btn--lg btn--base" type="submit">
                                        @lang('Get started')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right-icon lucide-arrow-up-right">
                                            <path d="M7 7h10v10"></path>
                                            <path d="M7 17 17 7"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row gy-4 mt-60">
                <div class="col-12">
                    <iframe class="contact-map" src="{{ $contactContent?->data_values?->google_map_link ?? '' }}" frameborder="0" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                </div>
            </div>
        </div>
    </section>

    @if (isset($sections->secs) && $sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('Template::sections.' . $sec)
        @endforeach
    @endif
@endsection
