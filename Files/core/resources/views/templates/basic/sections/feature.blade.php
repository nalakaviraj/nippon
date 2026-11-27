@php
    $content = getContent('featured_products.content', true);
    $products = App\Models\Product::featured()->limit(3)->get();
    $offers = App\Models\Offer::where('show_on_section', Status::ENABLE)->running()->limit(3)->get();
@endphp

<section class="feature my-60">
    <div class="container">
        <div class="row gy-4">
            @foreach ($offers as $offer)
                <div class="col-lg-6">
                    <x-product.card :offer="$offer" showcase="featured" />
                </div>
            @endforeach
        </div>
    </div>
</section>
