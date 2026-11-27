@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.brand.store', $brand?->id ?? '') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row gy-4">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>@lang('Logo')</label>
                                    <x-image-uploader name="logo" type="brand" class="w-100" :image="$brand?->logo ?? null" :required="$brand == null ? true : false" />
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="form-group">
                                    <label>@lang('Name')</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $brand?->name) }}" required>
                                </div>

                                <div class="form-group">
                                    <label>@lang('Slug')</label>
                                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $brand?->slug) }}" required>
                                    <div class="d-flex justify-content-between flex-wrap gap-2">
                                        <span class="text--small cursor-pointer italic text-muted" id="makeSlugBtn">@lang('Use Brand Name in Slug')</span>
                                        <span class="text--small text--danger italic slugMsg d-none">@lang('This slug already exists')</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>@lang('SEO Description')</label>
                                    <textarea name="description" class="form-control">{{ old('description', $brand?->seo_content?->description) }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>@lang('Social Title')</label>
                                    <input type="text" name="social_title" class="form-control" value="{{ old('social_title', $brand?->seo_content?->social_title) }}">
                                </div>

                                <div class="form-group">
                                    <label>@lang('Social Description')</label>
                                    <textarea name="social_description" class="form-control">{{ old('social_description', $brand?->se_content?->social_description) }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>@lang('Meta Keywords')</label>
                                    <small class="ms-2 mt-2">@lang('Separate multiple keywords by') <code>,</code>(@lang('comma')) @lang('or') <code>@lang('enter')</code> @lang('key')</small>
                                    <select name="keywords[]" class="form-control select2-auto-tokenize" multiple="multiple">
                                        @if (isset($brand?->seo_content?->keywords) && $brand->seo_content->keywords)
                                            @foreach ($brand->seo_content->keywords ?? [] as $option)
                                                <option value="{{ $option }}" selected>{{ __($option) }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>@lang('Meta Robots')</label>
                                    <input type="text" name="meta_robots" class="form-control" value="{{ old('meta_robots') }}">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <x-back route="{{ route('admin.brand.all') }}"/>
@endpush

@push('script')
    <script>
        (function($) {
            'use strict';

            const checkSlug = () => {
                let slug = $('[name=slug]').val();
                if (slug) {
                    var id = "{{ $brand?->id ?? 0 }}";
                    $.get(`{{ route('admin.brand.check.slug', '') }}/${id}`, {
                            slug: slug,
                        },
                        function(response) {
                            if (response.status) {
                                $('.slugMsg').removeClass('d-none');
                            } else {
                                $('.slugMsg').addClass('d-none');
                            }
                        });
                }
            }


            function createSlug(inputString) {
                if (!inputString) return '';
                return inputString
                    .trim()
                    .toLowerCase()
                    .replace(/[^\w\s-]/g, '')
                    .replace(/[\s_-]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            }

            const handleMakeSlugBtnClick = () => setSlugField($('[name=name]').val());
            const setSlugField = (value) => {
                if (!value) return false;
                $('[name=slug]').val(createSlug(value));
                checkSlug();
            };

            $('#makeSlugBtn').on('click', handleMakeSlugBtnClick);
            $('[name=slug]').on('focusout', checkSlug);

        })(jQuery);
    </script>
@endpush
