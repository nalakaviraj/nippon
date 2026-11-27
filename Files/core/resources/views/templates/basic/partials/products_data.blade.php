

<div class="row gy-4">
    @forelse ($products as $product)
        <div class="col-xsm-6 col-sm-6 col-lg-4 col-xxl-3">
            <x-product.card.index :product="$product" showcase="popular" />
        </div>
    @empty
        <div class="col-12">
            <x-empty-message message="No product found" />
        </div>
    @endforelse
</div>
