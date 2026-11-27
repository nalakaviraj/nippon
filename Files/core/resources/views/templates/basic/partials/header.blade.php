@php
    $categories = App\Models\Category::active()
        ->isParent()
        ->showInNavbar()
        ->whereHas('subcategories')
        ->with([
            'subcategories' => function ($q) {
                $q->active()
                    ->showInNavbar()
                    ->with([
                        'subcategories' => function ($q) {
                            $q->showInNavbar()->active();
                        },
                    ]);
            },
        ])
        ->get();
    $contactContent = getContent('contact.content', true);
@endphp

<div class="offcanvas offcanvas-end categories--offcanvas" tabindex="-1" id="categoryOffcanvas">
    <div class="offcanvas-header">
        <button type="button" class="btn btn--sm btn--close btn-soft--dark" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        <h5 class="offcanvas-title">
            @lang('All Categories')
        </h5>
        <form class="input-group input--group" method="GET" action="{{ route('products') }}">
            <button type="submit" class="input-group-text">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search">
                    <path d="m21 21-4.34-4.34"></path>
                    <circle cx="11" cy="11" r="8"></circle>
                </svg>
            </button>
            <input class="form-control form-control--sm form--control" name="search" type="search" placeholder="@lang('Search...')" value="{{ request()->search }}">
        </form>
    </div>
    <div class="offcanvas-body">
        <div class="category-block">
            <ul class="category-block-list">
                @foreach ($categories as $category)
                    <li class="category-block-list__item">
                        <div class="category-block-list__link">
                            <img class="icon" src="{{ getImage(getFilePath('categoryThumb') . '/' . $category->icon, getFileSize('categoryThumb')) }}" alt="@lang('Toggle')">
                            <a class="link" href="{{ route('categories', $category->slug) }}">
                                {{ __($category->name ?? '') }}
                            </a>
                            @if ($category->subcategories->count() > 0)
                                <button class="toggle" type="button" data-bs-toggle="collapse" data-bs-target="#category-collapse-{{ $loop->iteration }}">
                                    <i class="las la-angle-right"></i>
                                </button>
                            @endif
                        </div>

                        <div class="collapse" id="category-collapse-{{ $loop->iteration }}">
                            @foreach ($category->subcategories as $subcategory)
                                <div class="subcategory-block">
                                    <div class="subcategory-block__toggle">
                                        <img class="icon" src="{{ getImage(getFilePath('categoryThumb') . '/' . $subcategory?->icon, getFileSize('categoryThumb')) }}" alt="@lang('image')">
                                        <a class="link" href="{{ route('categories', $subcategory->slug) }}">{{ __($subcategory?->name ?? '') }}</a>
                                        @if ($subcategory->subcategories->count() > 0)
                                            <button class="toggle" type="button" data-bs-toggle="collapse" href="#{{ 'subcategory-collpase-' . $subcategory->slug . '-' . $loop->iteration }}">
                                                <i class="las la-plus"></i>
                                            </button>
                                        @endif
                                    </div>
                                    <div class="collapse" id="{{ 'subcategory-collpase-' . $subcategory->slug . '-' . $loop->iteration }}">
                                        <ul class="subcategory-block-list">
                                            @foreach ($subcategory->subcategories as $childSubcategory)
                                                <li class="subcategory-block-list__item">
                                                    <a class="subcategory-block-list__link" href="{{ route('categories', $childSubcategory->slug) }}">
                                                        {{ __($childSubcategory?->name ?? '') }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-end menu--offcanvas" tabindex="-1" id="menuOffcanvas">
    <div class="offcanvas-header">
        <a class="header-logo order-2" href="{{ route('home') }}">
            <img src="{{ siteLogo('dark') }}" alt="@lang('logo')">
        </a>
        <button type="button" class="btn btn--sm btn--close btn-soft--dark" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="header-menu style-two">
            <li class="header-menu__item {{ menuActive('products') }}">
                <a class="header-menu__link" href="{{ route('products') }}">
                    @lang('Shop')
                </a>
            </li>
            @foreach ($pages as $page)
                <li class="header-menu__item {{ menuActive('pages', $page->slug) }}">
                    <a class="header-menu__link" href="{{ route('pages', $page->slug) }}">
                        {{ __($page?->name ?? '') }}
                    </a>
                </li>
            @endforeach
            <li class="header-menu__item {{ menuActive('blogs') }}">
                <a class="header-menu__link" href="{{ route('blogs') }}">
                    @lang('Blog')
                </a>
            </li>
            <li class="header-menu__item {{ menuActive('contact') }}">
                <a class="header-menu__link" href="{{ route('contact') }}">
                    @lang('Contact')
                </a>
            </li>
            <li class="header-menu__item {{ menuActive('user.order.track') }}">
                <a class="header-menu__link" href="{{ route('user.order.track') }}">
                    @lang('Track Order')
                </a>
            </li>
        </ul>
    </div>
</div>

<header class="header {{ !request()->routeIs('home') ? 'internal-page-header' : '' }}">
    <div class="header-top">
        <div class="container">
            <div class="header-top__inner">
                <ul class="header-contact">
                    <li class="header-contact__item">
                        <a class="header-contact__link" href="mailto:{{ $contactContent?->data_values?->email_address ?? 'javascript:void(0)' }}">
                            <span class="icon"><i class="las la-envelope"></i></span>
                            <span class="text">
                                {{ $contactContent?->data_values?->email_address ?? '' }}
                            </span>
                        </a>
                    </li>
                    <li class="header-contact__item">
                        <a class="header-contact__link" href="tel:+{{ $contactContent?->data_values?->number ?? 'javascript:void(0)' }}">
                            <span class="icon">
                                <i class="las la-phone-alt"></i>
                            </span>
                            <span class="text">
                                {{ $contactContent?->data_values?->number ?? '' }}
                            </span>
                        </a>
                    </li>
                </ul>
                <ul class="header-menu">
                    <li class="header-menu__item {{ menuActive('products') }}">
                        <a class="header-menu__link" href="{{ route('products') }}">
                            @lang('Shop')
                        </a>
                    </li>
                    @foreach ($pages as $page)
                        <li class="header-menu__item {{ menuActive('pages', $page->slug) }}">
                            <a class="header-menu__link" href="{{ route('pages', $page->slug) }}">
                                {{ __($page?->name ?? '') }}
                            </a>
                        </li>
                    @endforeach
                    <li class="header-menu__item {{ menuActive('blogs') }}">
                        <a class="header-menu__link" href="{{ route('blogs') }}">
                            @lang('Blog')
                        </a>
                    </li>
                    <li class="header-menu__item {{ menuActive('contact') }}">
                        <a class="header-menu__link" href="{{ route('contact') }}">
                            @lang('Contact')
                        </a>
                    </li>
                    <li class="header-menu__item {{ menuActive('user.order.track') }}">
                        <a class="header-menu__link" href="{{ route('user.order.track') }}">
                            @lang('Track Order')
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="header-bottom">
        <div class="container">
            <div class="header-bottom__inner">
                <a class="header-logo order-2" href="{{ route('home') }}">
                    <img src="{{ siteLogo('dark') }}" alt="@lang('logo')">
                </a>

                <form class="header-search order-4 order-lg-3" method="GET" action="{{ route('products') }}">
                    <input class="header-search__input" type="search" name="search" placeholder="@lang('Search Products')" value="{{ request()->search }}">
                    <button class="header-search__btn" type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search">
                            <path d="m21 21-4.34-4.34" />
                            <circle cx="11" cy="11" r="8" />
                        </svg>
                    </button>
                </form>

                <div class="header-action order-3 order-lg-4">
                    <ul class="header-option">
                        <li class="header-option__item">
                            <button class="header-option__btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#categoryOffcanvas" aria-controls="categoryOffcanvas">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-grid-icon lucide-layout-grid">
                                    <rect width="7" height="7" x="3" y="3" rx="1"></rect>
                                    <rect width="7" height="7" x="14" y="3" rx="1"></rect>
                                    <rect width="7" height="7" x="14" y="14" rx="1"></rect>
                                    <rect width="7" height="7" x="3" y="14" rx="1"></rect>
                                </svg>
                            </button>
                        </li>
                        <li class="header-option__item">
                            <a class="header-option__btn" href="{{ route('wishlist.index') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart-icon lucide-heart">
                                    <path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                </svg>
                                <span class="calc-size count wishlistCount">0</span>
                            </a>
                        </li>
                        <li class="header-option__item">
                            <a class="header-option__btn shop-cart" href="javascript:void(0)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart">
                                    <circle cx="8" cy="21" r="1" />
                                    <circle cx="19" cy="21" r="1" />
                                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                                </svg>
                                <span class="calc-size count cartCount">0</span>
                            </a>
                        </li>
                        <li class="header-option__item d-lg-none">
                            <button class="header-option__btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuOffcanvas" aria-controls="menuOffcanvas">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu-icon lucide-menu">
                                    <path d="M4 5h16" />
                                    <path d="M4 12h16" />
                                    <path d="M4 19h16" />
                                </svg>
                            </button>
                        </li>
                    </ul>

                    @auth
                        <div class="dropdown dropdown--profile">
                            <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-icon lucide-user">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <div class="dropdown-menu__body">
                                    <a class="dropdown-item" href="{{ route('user.home') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layout-dashboard-icon lucide-layout-dashboard">
                                            <rect width="7" height="9" x="3" y="3" rx="1" />
                                            <rect width="7" height="5" x="14" y="3" rx="1" />
                                            <rect width="7" height="9" x="14" y="12" rx="1" />
                                            <rect width="7" height="5" x="3" y="16" rx="1" />
                                        </svg>
                                        <span class="text">@lang('Dashboard')</span>
                                    </a>
                                    <a class="dropdown-item" href="{{ route('user.profile.setting') }}">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M15 9C15 7.34315 13.6569 6 12 6C10.3431 6 9 7.34315 9 9C9 10.6569 10.3431 12 12 12C13.6569 12 15 10.6569 15 9Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                            <path d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                            <path d="M17 17C17 14.2386 14.7614 12 12 12C9.23858 12 7 14.2386 7 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                        <span class="text">@lang('Profile Setting')</span>
                                    </a>
                                    <a class="dropdown-item" href="{{ route('user.change.password') }}">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M4.26781 18.8447C4.49269 20.515 5.87613 21.8235 7.55966 21.9009C8.97627 21.966 10.4153 22 12 22C13.5847 22 15.0237 21.966 16.4403 21.9009C18.1239 21.8235 19.5073 20.515 19.7322 18.8447C19.879 17.7547 20 16.6376 20 15.5C20 14.3624 19.879 13.2453 19.7322 12.1553C19.5073 10.485 18.1239 9.17649 16.4403 9.09909C15.0237 9.03397 13.5847 9 12 9C10.4153 9 8.97627 9.03397 7.55966 9.09909C5.87613 9.17649 4.49269 10.485 4.26781 12.1553C4.12105 13.2453 4 14.3624 4 15.5C4 16.6376 4.12105 17.7547 4.26781 18.8447Z" stroke="currentColor" stroke-width="2"></path>
                                            <path d="M7.5 9V6.5C7.5 4.01472 9.51472 2 12 2C14.4853 2 16.5 4.01472 16.5 6.5V9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                            <path d="M16 15.49V15.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M12 15.49V15.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M8 15.49V15.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                        <span class="text">@lang('Change Password')</span>
                                    </a>
                                    <a class="dropdown-item logout" href="{{ route('user.logout') }}">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M15 17.625C14.9264 19.4769 13.3831 21.0494 11.3156 20.9988C10.8346 20.987 10.2401 20.8194 9.05112 20.484C6.18961 19.6768 3.70555 18.3203 3.10956 15.2815C3 14.723 3 14.0944 3 12.8373V11.1627C3 9.90561 3 9.27705 3.10956 8.71846C3.70555 5.67965 6.18961 4.32316 9.05112 3.51603C10.2401 3.18064 10.8346 3.01295 11.3156 3.00119C13.3831 2.95061 14.9264 4.52307 15 6.37501" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                            <path d="M21 12H10M21 12C21 11.2998 19.0057 9.99153 18.5 9.5M21 12C21 12.7002 19.0057 14.0085 18.5 14.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <span class="text">@lang('Logout')</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <a class="header-user2" href="{{ route('user.login') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-icon lucide-user">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>

@push('script')
    <script>
        (function() {
            'use strict';
            $('.js-category-select').on('change', function() {
                var url = $(this).val();
                if (url) {
                    window.location = url;
                }
            });

            let cartCount = "{{ getCartItemsCount() }}";
            showCartCount(cartCount);

            PubSub.subscribe('cartCountChanged', function(msg, cartCount) {
                showCartCount(cartCount);
            });

            function showCartCount(cartCount) {
                if (cartCount > 0) {
                    $('.cartCount').removeClass('d-none');
                    $('.cartCount').text(cartCount);
                } else {
                    $('.cartCount').addClass('d-none');
                }
            }

            let wishlistCount = "{{ getWishlists()->count() }}";
            showWishlistCount(wishlistCount);

            PubSub.subscribe('wishlistCountChanged', function(msg, wishlistCount) {
                showWishlistCount(wishlistCount);
            });

            function showWishlistCount(wishlistCount) {

                if (wishlistCount > 0) {
                    $('.wishlistCount').removeClass('d-none');
                    $('.wishlistCount').text(wishlistCount);
                } else {
                    $('.wishlistCount').addClass('d-none');
                }
            }
        })(jQuery)
    </script>
@endpush
