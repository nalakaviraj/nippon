@props(['product', 'title' => 'We found other products you might like'])

@if (!blank($product->productCrossSells->take($product->cross_sell_quantity)))
    <section class="cross-sells my-60">
        <div class="large-container">
            <div class="cross-sells__inner">
                <div class="section-heading style-left">
                    <h4 class="section-heading__titl">{{ __($title) }}</h4>
                </div>
                <div class="row">
                    @foreach ($product->productCrossSells->take($product->cross_sell_quantity) as $productUpSell)
                        <div class="col-lg-2">
                            <x-product.card.index :product="$productUpSell->linkedProduct" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @push('style')
        <style>
            .cross-sells__inner {
                padding: 60px;
                border-radius: 10px;
                position: relative;
            }

            @media screen and (max-width: 991px) {
                .cross-sells__inner {
                    padding: 40px;
                }
            }

            @media screen and (max-width: 575px) {
                .cross-sells__inner {
                    padding: 30px;
                }
            }

            .cross-sells__inner:before {
                position: absolute;
                content: "";
                width: 100%;
                height: 100%;
                inset: 0;
                opacity: 0.19;
                background-color: hsl(var(--base));
                z-index: -1;
                border-radius: inherit;
            }

            .cross-sells .shop-block-one {
                position: relative;
                padding: 12px;
                -webkit-box-sizing: border-box;
                box-sizing: border-box;
                border: 1px solid transparent;
                background-color: hsl(var(--white));
                border-radius: 10px;
                height: 100%;
                -webkit-transition: 0.3s ease;
                transition: 0.3s ease;
            }

            .cross-sells .shop-block-one .inner-box .image-box {
                width: 100%;
                aspect-ratio: 1/1;
                border-radius: 8px;
                border: 1px dashed black;
                background-color: #FFF6F8;
                margin-inline: auto;
                overflow: hidden;
            }

            .cross-sells .shop-block-one .inner-box .image-box img {
                width: 100%;
                height: 100%;
                display: block;
                -o-object-fit: cover;
                object-fit: cover;
                -webkit-transition: 0.3s ease-in-out;
                transition: 0.3s ease-in-out;
            }
        </style>
    @endpush
@endif
