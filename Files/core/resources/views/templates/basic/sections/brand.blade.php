@php
    $brandContent = getContent('brand.content', true);
    $brands = App\Models\Brand::active()->latest()->take(8)->get();
@endphp
<section class="brand my-120">
    <div class="container">
        <div class="brand-card">
            <div class="row gy-4 align-items-center">
                <div class="col-xl-4">
                    <div class="section-heading style-left">
                        <span class="section-heading__tagline">
                            {{ __($brandContent?->data_values?->tag ?? '') }}
                        </span>
                        <div class="section-heading__inner">
                            <h2 class="section-heading__title">
                                {{ __($brandContent?->data_values?->title ?? '') }}
                            </h2>
                        </div>
                    </div>

                    <a class="btn btn--base" href="{{ url($brandContent?->data_values?->button_url ?? '') }}">
                        {{ __($brandContent?->data_values?->button ?? '') }}
                    </a>
                </div>
                <div class="col-xl-8">
                    <div class="row justify-content-center gy-4">
                        @foreach ($brands as $brand)
                            <div class="col-md-3 col-4">
                                <a class="brand-item" href="{{ route('brands', $brand->slug) }}">
                                    <div class="brand-item__logo">
                                        <img src="{{ getImage(getFilePath('brand') . '/' . $brand?->logo, getFileSize('brand')) }}"
                                            alt="@lang('brand image')">
                                    </div>
                                    <span class="brand-item__name">
                                        {{ __($brand?->name ?? '') }}
                                    </span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
