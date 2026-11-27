@extends('Template::layouts.frontend')
@section('content')
    @php
        $content = getContent('blog.content', true);
    @endphp

    <section class="blog my-120">
        <div class="container">
            <div class="section-heading">
                <span class="section-heading__tagline">
                    {{ __($blogContent?->data_values?->tag ?? '') }}
                </span>
                <h2 class="section-heading__title">
                    {{ __($blogContent?->data_values?->title ?? '') }}
                </h2>
            </div>
            @include('Template::partials.blog_items', ['blogs' => $blogs])
        </div>
    </section>

    @if (isset($sections) && $sections != null)
        @foreach (json_decode($sections) as $sec)
            @include('Template::sections.' . $sec)
        @endforeach
    @endif
@endsection
