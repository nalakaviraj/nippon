@props(['product' => null, 'category' => null])

<div class="breadcrumb">
    <div class="container ">
        <div class="row">
            <div class="breadcrumb__wrapper">
                <ul class="breadcrumb__list">
                    <li class="breadcrumb__item"><a href="{{ route('home') }}" class="breadcrumb__link">@lang('Home')</a> </li>

                    @if (request()->routeIs('categories'))
                        <li class="breadcrumb__item"><i class="fa-solid fa-circle"></i></li>
                        <li class="breadcrumb__item"> <a href="{{ route('categories') }}" class="breadcrumb__link"> @lang('Categories') </a> </li>
                        @if ($category)
                            <li class="breadcrumb__item"><i class="fa-solid fa-circle"></i></li>
                            <li class="breadcrumb__item"> <span class="breadcrumb__item-text"> {{ __($category->name) }} </span> </li>
                        @endif
                    @else
                        <li class="breadcrumb__item"><i class="fa-solid fa-circle"></i></li>
                        <li class="breadcrumb__item"> <a href="{{ route('products') }}" class="breadcrumb__link">@lang('Products')</a> </li>

                        @if ($product)
                            <li class="breadcrumb__item"><i class="fa-solid fa-circle"></i></li>
                        @endif
                    @endif
                    @if ($product)
                        <li class="breadcrumb__item"> <span class="breadcrumb__item-text"> {{ __($product->name) }}</span> </li>
                    @endif

                </ul>
            </div>
        </div>
    </div>
</div>
