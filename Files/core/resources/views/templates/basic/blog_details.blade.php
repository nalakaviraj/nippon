@extends('Template::layouts.frontend')
@section('content')
    <section class="blog-details py-60">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-8 col-xl-9">
                    <div class="blog-details__content">
                        <div class="blog-details__content-top">
                            <img class="blog-details__thumb"
                                src="{{ frontendImage('blog', $blog->data_values?->image ?? '', '1240x550') }}"
                                alt="">
                        </div>
                        <div class="blog-details__content-main">
                            <h3 class="blog-details__title">
                                {{ __($blog->data_values?->title ?? '') }}
                            </h3>
                            <span class="blog-details__date">
                                <i class="las la-clock"></i>
                                {{ showDateTime($blog->created_at, 'F d, Y') }}
                            </span>
                            <div class="blog-details__desc">
                                @php echo $blog->data_values?->description; @endphp
                            </div>
                        </div>
                    </div>
                    <div class="card custom--card mt-4">
                        <div class="card-body">
                            <h6 class="card-title mb-3 text-center">
                                @lang('Share now')
                            </h6>
                            <ul class="social-list  style-two mx-auto w-fit-content">
                                <li class="social-list__item">
                                    <a class="social-list__link"
                                        href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                        target="_blank">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li class="social-list__item">
                                    <a class="social-list__link"
                                        href="https://twitter.com/intent/tweet?text={{ __($blog->data_values?->title ?? '') }}&amp;url={{ urlencode(url()->current()) }}"
                                        target="_blank">
                                        <i class="fa-brands fa-x-twitter"></i>
                                    </a>
                                </li>
                                <li class="social-list__item">
                                    <a class="social-list__link"
                                        href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{ urlencode(url()->current()) }}&amp;title={{ __($blog->data_values?->title ?? '') }}&amp;summary={{ strip_tags($blog->data_values?->description ?? '') }}"
                                        target="_blank">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                </li>
                                <li class="social-list__item">
                                    <a class="social-list__link"
                                        href="https://pinterest.com/pin/create/button/?url={{ urlencode(url()->current()) }}&media={{ frontendImage('blog', $blog->data_values->image ?? '', '965x470') }}&description={{ __($blog->data_values->title ?? '') }}"
                                        target="_blank">
                                        <i class="fab fa-pinterest-p"></i>
                                    </a>
                                </li>
                            </ul>
                            <div class="blog-details-divider my-3">
                                <span class="blog-details-divider__text">@lang('Or')</span>
                            </div>
                            <div class="input-group input--group input--group-copy">
                                <input class="form-control form--control copy-input" type="text"
                                    value="{{ url()->current() }}">
                                <button class="btn btn--sm btn--icon btn--base copy-btn" type="button">
                                    <i class="las la-copy"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-xl-3">
                    <aside class="blog-details-sidebar">
                        <div class="blog-details-sidebar__header">
                            <h6 class="blog-details-sidebar__title mb-0">@lang('Recent Blogs')</h6>
                        </div>
                        <div class="blog-details-sidebar__body">
                            <ul class="latest-blog">
                                @foreach ($recentBlogs as $recentBlog)
                                    <li class="latest-blog-item">
                                        <img class="latest-blog-item__thumb"
                                            src="{{ frontendImage('blog', $recentBlog?->data_values?->image ?? '', '620x275') }}"
                                            alt="@lang('image')">
                                        <div class="latest-blog-item__content">
                                            <h6 class="latest-blog-item__title">
                                                <a href="{{ route('blog.details', $recentBlog->slug) }}">
                                                    {{ __($recentBlog?->data_values?->title ?? '') }}
                                                </a>
                                            </h6>
                                            <span class="latest-blog-item__date">
                                                {{ showDateTime($recentBlog?->created_at ?? '', 'd M Y') }}
                                            </span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('fbComment')
    @php echo loadExtension('fb-comment') @endphp
@endpush
