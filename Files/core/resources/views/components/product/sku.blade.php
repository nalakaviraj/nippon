@php
    $sku = null;
    if ($product->isSimple() || $product->isGrouped() || $product->isExternal()) {
        $sku = $product->sku;
    }
    if ($product->isVariable()) {
        if ($selectedVariation) {
            $sku = $selectedVariation->sku;
        }
    }
@endphp

@if ($sku)
    <li class="sku-block">
        <strong>@lang('Product SKU') :</strong><span class="sku-text">{{ $sku }}</span>
    </li>
@endif
    