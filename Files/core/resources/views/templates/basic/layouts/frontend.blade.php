@extends('Template::layouts.app')
@section('panel')
    @include('Template::partials.cart_sidebar')
    @include('Template::partials.header')
    <main class="page-wrapper">
        @if (!request()->routeIs(['home', 'maintenance']))
            @include('Template::sections.page_banner')
        @endif

        @yield('content')
    </main>
    @include('Template::partials.footer')
@endsection
