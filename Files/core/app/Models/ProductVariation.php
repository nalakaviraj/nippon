<?php

namespace App\Models;

use App\Constants\Status;
use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model {
    protected $appends = ['price'];

    protected $casts = [
        'attribute_values' => 'object'
    ];

    public function getName() {
        return $this->attributeValueModels->pluck('name')->join(' - ');
    }

    public function getAttributeValueModelsAttribute() {
        return $this->attributeValues->whereIn('id', $this->attribute_values ?? []);
    }

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function getPriceAttribute() {
        $product = $this->product ?? null;

        $now = now();

        if (
            $this->sale_is_scheduled &&
            $this->schedule_sale_start &&
            $this->schedule_sale_end &&
            $now->between($this->schedule_sale_start, $this->schedule_sale_end)
        ) {
            return $this->sale_price;
        }

        $offers = collect();

        if ($product && $product->offers) {
            $offers = $product->offers;
        }

        $offer = $offers->filter(function ($offer) {
            return $offer->status == 1 &&
                $offer->start_at <= now() &&
                $offer->end_at >= now();
        })->sortBy('priority')->first();

        if ($offer) {
            if ($offer->isFixed()) {
                return $this->regular_price - $offer->amount;
            } else {
                $discount = ($this->regular_price * $offer->amount) / 100;
                return max(0, $this->regular_price - $discount);
            }
        }

        if ($this->isOnSale()) {
            return $this->sale_price;
        }

        return $this->regular_price;
    }

    public function isOnOffer() {
        $offer = $this->product?->offers()->running()->orderBy('priority')->first();

        return !is_null($offer);
    }

    public function isOnSale() {
        if ($this->sale_price && $this->sale_price > 0) {
            if ($this->schedule_sale_start) {
                if (now()->greaterThanOrEqualTo($this->schedule_sale_start)) {
                    if ($this->schedule_sale_end) {
                        if (now()->lessThanOrEqualTo($this->schedule_sale_end)) {
                            return true;
                        }
                        return false;
                    }
                    return true;
                }
                return false;
            }
            return true;
        }
        return false;
    }

    public function attributeValues() {
        return $this->belongsToMany(
            AttributeValue::class,
            'attribute_value_product',
            'product_id',
            'attribute_value_id',
            'product_id'
        );
    }

    public function stockUnit() {
        return $this->belongsTo(StockUnit::class);
    }

    public function media() {
        return $this->hasMany(ProductMedia::class, 'variation_id');
    }

    public function getMainImageAttribute() {
        return $this->media()->where('is_main', 1)->first()?->path;
    }

    public function getImagesSrcAttribute() {
        return collect([$this->main_image])
            ->merge($this->media()->pluck('path')->toArray())
            ->unique()
            ->filter()
            ->map(fn($path) => getImageSrc('product', $path ?? ''))
            ->values();
    }

    public function trackInventory() {
        return $this->inventory_type == Status::TRACK_INVENTORY;
    }

    public function doNotTrackInventory() {
        return $this->inventory_type == Status::DONT_TRACK_INVENTORY;
    }
}
