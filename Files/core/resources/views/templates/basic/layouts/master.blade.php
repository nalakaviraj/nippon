@extends('Template::layouts.app')
@section('panel')
    @include('Template::partials.cart_sidebar')
    @include('Template::partials.header')
    <main class="page-wrapper">
        @include('Template::sections.page_banner')
        <section class="dashboard my-120">
            <div class="container">
                <div class="dashboard-wrapper">
                    @include('Template::partials.sidebar')
                    <div class="dashboard-body">
                        <button class="btn btn--sm btn--base navigation-bar mb-4 d-xl-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="feather feather-menu">
                                <line x1="3" y1="12" x2="21" y2="12"></line>
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <line x1="3" y1="18" x2="21" y2="18"></line>
                            </svg>
                            @lang('Open Menu')
                        </button>
                        @yield('content')
                    </div>
                </div>
            </div>
        </section>
    </main>
    @include('Template::partials.footer')
@endsection
