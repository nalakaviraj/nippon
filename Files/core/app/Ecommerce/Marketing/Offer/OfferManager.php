<?php

namespace App\Ecommerce\Marketing\Offer;

use App\Constants\Status;
use App\Models\Product;
use App\Models\ProductVariation;

class OfferManager
{
    private Product $product;

    private $bestOffer = null;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    public function getBestOfferFor()
    {
        $this->bestOffer = $this->product->offers()->running()->orderBy('priority')->first();
        return $this;
    }

    public function getPriceAfterOffer(?ProductVariation $variation = null)
    {
        $product = $this->product;
        $offer = $this->bestOffer;

        if ($variation) {
            $regularPrice = floatval($variation->regular_price);
            $salePrice = floatval($variation->sale_price);
        } elseif ($product->isVariable() && $product->variations->isNotEmpty()) {
            $regularPrices = $product->variations->pluck('regular_price')->map(fn($p) => floatval($p))->filter();
            $salePrices = $product->variations->pluck('sale_price')->map(fn($p) => floatval($p))->filter();

            $regularPrice = $regularPrices->min() ?? 0;
            $salePrice = $salePrices->filter(fn($p) => $p > 0 && $p < $regularPrice)->min() ?? 0;
        } else {
            $regularPrice = floatval($product->regular_price);
            $salePrice = floatval($product->sale_price);
        }

        if ($regularPrice <= 0) {
            return [
                'original_price' => 0,
                'final_price'    => 0,
                'offer_discount' => 0,
                'note'           => 'No valid regular price found',
            ];
        }

        // apply offer if exists, based on REGULAR price
        if ($offer) {
            $finalPrice = match ($offer->discount_type) {
                Status::OFFER_FIXED   => max(0, $regularPrice - floatval($offer->amount)),
                Status::OFFER_PERCENT => max(0, $regularPrice - ($regularPrice * floatval($offer->amount) / 100)),
                default               => $regularPrice,
            };

            return [
                'original_price' => $regularPrice,
                'final_price'    => getAmount($finalPrice),
                'offer_discount' => getAmount($regularPrice - $finalPrice),
                'offer_id'       => $offer->id,
                'discount_type'  => $offer->discount_type,
            ];
        }

        $finalPrice = ($salePrice > 0 && $salePrice < $regularPrice) ? $salePrice : $regularPrice;

        return [
            'original_price' => $regularPrice,
            'final_price'    => getAmount($finalPrice, 2),
            'offer_discount' => getAmount($regularPrice - $finalPrice, 2),
        ];
    }


}
