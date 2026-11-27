@php
    $selectedLanguage = App\Models\Language::where('code', session('lang'))->first();
    $languages = App\Models\Language::where('code', '!=', $selectedLanguage->code)->get();
@endphp

<div class="dropdown lang-box">
    <button class="lang-box-btn" data-bs-toggle="dropdown">
        <span class="thumb">
            <img class="fit-image" src="{{ getImage(getFilePath('language') . '/' . $selectedLanguage->image, getFileSize('language')) }}" alt="en">
        </span>
        <span class="text">{{ __($selectedLanguage->name) }}</span>
        <span class="icon">
            <i class="fas fa-angle-down"></i>
        </span>
    </button>
    <ul class="dropdown-menu">
        @foreach ($languages as $language)
            <li class="lang-box-item" data-code="en">
                <a href="{{ route('lang', $language->code) }}" class="lang-box-link">
                    <div class="thumb">
                        <img class="fit-image" src="{{ getImage(getFilePath('language') . '/' . $language->image, getFileSize('language')) }}" alt="en">
                    </div>
                    <span class="text">{{ __($language->name) }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</div>
