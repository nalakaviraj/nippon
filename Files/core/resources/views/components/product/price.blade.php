@props(['product', 'variations', 'selectedVariation'])

@php
    $priceHtml = '';
    $thePrice = 0;
    if ($product->isGrouped()) {
        $products = $product->groupedProducts->pluck('groupedProduct');
        $startingPrice = 0;
        $minPrices = [];

        foreach ($products as $groupedProductItem) {
            $itemMinPrice = collect($groupedProductItem->variations->pluck('price'))
                ->merge($groupedProductItem->price)
                ->filter(fn($price) => $price > 0)
                ->sort()
                ->first();
            array_push($minPrices, $itemMinPrice);
        }

        if (count($minPrices)) {
            $startingPrice = min($minPrices);
        }

        echo '<span><span class="price-label">' .
            trans('Starting at') .
            '</span> ' .
            showAmount($startingPrice) .
            '</span>';
    } elseif ($product->isSimple() || $product->isExternal()) {
        $original = $product->regular_price;
        $current = $product->price;
        $hasDiscount = $current < $original;

        $priceHtml = $hasDiscount
            ? '<span>' . showAmount($current) . '</span> <del>' . showAmount($original) . '</del>'
            : '<span>' . showAmount($current) . '</span>';

        $thePrice = $current;
    } elseif ($product->isVariable()) {
        if (isset($selectedVariation) && $selectedVariation) {
            $regularPrice = $selectedVariation->regular_price;
            $actualPrice = $selectedVariation->price;

            $hasDiscount = $actualPrice < $regularPrice;
            $priceHtml = $hasDiscount
                ? '<span>' . showAmount($actualPrice) . '</span> <del>' . showAmount($regularPrice) . '</del>'
                : '<span>' . showAmount($actualPrice) . '</span>';

            $thePrice = $actualPrice;
        } else {
            $finalPrices = $variations->map(function ($variation) {
                return [
                    'regular' => floatval($variation->regular_price),
                    'final' => floatval($variation->price),
                ];
            });
            $regularPrices = $finalPrices->pluck('regular');
            $finals = $finalPrices->pluck('final');

            $minReg = $regularPrices->min() ?: 0;
            $maxReg = $regularPrices->max() ?: 0;
            $minFinal = $finals->min() ?: 0;
            $hasDiscount = $minFinal < $minReg;

            $minAmo = $minFinal < $minReg ? $minFinal : $minReg;

            if ($minAmo != $maxReg) {
                $priceHtml = showAmount($minAmo) . ' - ' . showAmount($maxReg);
                $thePrice = $minReg;
            } else {
                $priceHtml = showAmount($minAmo);
                $thePrice = $minReg;
            }
        }
    }
@endphp

@if ($thePrice && $priceHtml != '')
    <span data-price="{{ $thePrice }}">
        @php echo $priceHtml @endphp
    </span>
@endif
<input type="hidden" name="amount">
