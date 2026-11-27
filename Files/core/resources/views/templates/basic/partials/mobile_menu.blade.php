@php
    $language = \App\Models\Language::all();
    $currLang = $language->where('code', session('lang'))->first();
@endphp
<div class="close-btn">
    <i class="fas fa-times"></i>
</div>
<div class="menu-backdrop"></div>

<nav class="menu-box">
    <div class="nav-logo d-flex gap-2 align-content-center justify-content-center align-items-center">
        <a href="{{ route('home') }}" class="flex-shrink-0">
            <img src="{{ siteLogo('dark') }}" alt="@lang('Logo')">
        </a>
        <div class="custom-dropdown flex-shrink-0">
            <div class="custom-dropdown__selected">
                <span class="thumb">
                    <img class="custom-dropdown__img" src="{{ getImage(getFilePath('language') . '/' . $currLang?->image ?? '', getFileSize('language')) }}" alt="@lang('img')">
                </span>
                <span class="text text-white">{{ __($currLang?->name ?? '') }}</span>
            </div>
            <ul class="custom-dropdown__list">
                @foreach ($language as $item)
                    <li class="custom-dropdown__list-item langChange" data-value="{{ $item->code }}">
                        <span class="thumb">
                            <img class="custom-dropdown__img" src="{{ getImage(getFilePath('language') . '/' . $item?->image ?? '', getFileSize('language')) }}" alt="img">
                        </span>
                        <span class="text">{{ __($item?->name ?? '') }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="menu-outer">
        <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
    </div>
</nav>
