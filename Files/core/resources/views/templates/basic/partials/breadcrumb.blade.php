<section class="breadcrumb py-60 bg-img" data-background-image="assets/templates/basic/images/thumbs/cat-thumb1.png">
    <div class="large-container">
        <div class="breadcrumb__wrapper">
            <h3 class="breadcrumb__title">{{ __($pageTitle) }}</h3>
            <ul class="breadcrumb__list">
                <li class="breadcrumb__item">
                    <a href="{{ route('home') }}" class="breadcrumb__link">
                        <i class="las la-home"></i> @lang('Home')
                    </a>
                </li>
                <li class="breadcrumb__item"><i class="las fa-arrow-right"></i></li>
                <li class="breadcrumb__item"> <span class="breadcrumb__item-text">{{ __($pageTitle) }}</span>
                </li>
            </ul>
        </div>
    </div>
</section>
