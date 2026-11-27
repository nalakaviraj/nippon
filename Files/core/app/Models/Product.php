<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use GlobalStatus;

    protected $guarded = [];
    protected $casts = ['specifications' => 'object'];
    protected $appends = ['avg_rating_calc', 'total_review_calc'];

    protected static function booted()
    {
        static::saved(function ($product) {
            $expectedSlug = Str::slug($product->name) . '-' . $product->id;

            if ($product->slug !== $expectedSlug) {
                $product->updateQuietly(['slug' => $expectedSlug]);
            }
        });
    }

    public static function topSelling($limit = 10, $paginate = false)
    {
        $products = self::leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->selectRaw('products.*, COALESCE(sum(order_items.quantity),0) total_sold')
            ->where('orders.status', '=', Status::ORDER_DELIVERED)
            ->groupBy('products.id')
            ->withCount(['reviews' => fn($review) => $review->approved()])
            ->withAvg(['reviews' => fn($review1) => $review1->approved()], 'rating')
            ->orderBy('total_sold', 'desc');

        if ($paginate) {
            return $products->searchable(['name'])->filter(['brand_id'])->distinct()->paginate(getPaginate());
        }

        return $products->limit($limit)->get();
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function attributeValues()
    {
        return $this->belongsToMany(AttributeValue::class);
    }

    public function shippingClass()
    {
        return $this->belongsTo(ShippingClass::class, 'shipping_class');
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class, 'tax_class');
    }

    public function media()
    {
        return $this->hasMany(ProductMedia::class, 'product_id')
            ->where('variation_id', 0);
    }

    public function productAttributes()
    {
        return $this->hasMany(ProductAttribute::class, 'product_id');
    }

    public function getMainImageAttribute()
    {
        return $this->media->firstWhere('is_main', 1)?->path;
    }

    public function getMainImagesSrcAttribute()
    {
        return collect([$this->main_image])
            ->merge($this->media()->pluck('path')->toArray())
            ->unique()
            ->filter()
            ->map(fn($path) => getImageSrc('product', $path ?? ''))
            ->values();
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function scopeSimple($query)
    {
        return $query->where('product_type', 'simple');
    }

    public function scopeGrouped($query)
    {
        return $query->where('product_type', 'grouped');
    }

    public function scopeExternal($query)
    {
        return $query->where('product_type', 'external');
    }

    public function offers()
    {
        return $this->belongsToMany(Offer::class, 'offer_product');
    }

    public function campaigns()
    {
        return $this->belongsToMany(Campaign::class, 'campaign_product');
    }

    public function scopeVariable($query)
    {
        return $query->where('product_type', 'variable');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', Status::YES);
    }

    public function scopeDeals($query)
    {
        return $query->where('show_deals', Status::YES);
    }

    public function scopeLimitedStock($query)
    {
        return $query->where('limited_stock', Status::YES);
    }

    public function scopeFlashSell($query)
    {
        return $query->where('sale_is_scheduled', Status::YES)->where('schedule_sale_end', '>', now());
    }

    public function attributes()
    {
        return $this->belongsToMany(Attribute::class, 'product_attributes');
    }

    public function variations()
    {
        return $this->hasMany(ProductVariation::class);
    }

    public function isOnOffer()
    {
        $offer = $this->offers()->running()->orderBy('priority')->first();

        return !is_null($offer);
    }

    public function isOnSale()
    {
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

    public function getOnSaleBadgeAttribute()
    {
        if ($this->isOnSale()) {
            return '<span class="badge text-bg-primary">' . trans('On Sale') . '</span>';
        }

        return null;
    }


    public function badgeData()
    {
        $html = '';
        if ($this->status == Status::ENABLE) {
            $html = '<span class="badge badge--success">' . trans('Active') . '</span>';
        } else {
            $html = '<span class="badge badge--warning">' . trans('Inactive') . '</span>';
        }
        return $html;
    }

    public function getProductTypeBadgeAttribute()
    {
        if ($this->product_type == 'simple') {
            return '<div class="badge badge--primary">' . trans('Simple') . '</div>';
        } else if ($this->product_type == 'variable') {
            return '<div class="badge badge--success">' . trans('Variable') . '</div>';
        } else if ($this->product_type == 'grouped') {
            return '<div class="badge badge--info">' . trans('Grouped') . '</div>';
        } else if ($this->product_type == 'external') {
            return '<div class="badge badge--warning">' . trans('External') . '</div>';
        }
    }

    public function groupedProducts()
    {
        return $this->hasMany(ProductGrouped::class, 'product_id');
    }

    public function productUpSells()
    {
        return $this->hasMany(ProductUpSell::class, 'product_id')->with('linkedProduct');
    }

    public function productCrossSells()
    {
        return $this->hasMany(ProductCrossSell::class, 'product_id')->with('linkedProduct');
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class)->with('user');
    }

    public function getAvgRatingCalcAttribute()
    {
        return $this->reviews()->approved()->avg('rating') ?? 0;
    }

    public function getTotalReviewCalcAttribute()
    {
        return $this->reviews()->approved()->count();
    }


    public function stockUnit()
    {
        return $this->belongsTo(StockUnit::class);
    }

    public function getPriceAttribute()
    {
        $now = now();
        if (
            $this->sale_is_scheduled &&
            $this->schedule_sale_start &&
            $this->schedule_sale_end &&
            $now->between($this->schedule_sale_start, $this->schedule_sale_end)
        ) {
            return $this->sale_price;
        }

        $offer = $this->relationLoaded('offers')
            ? $this->offers->first(function ($offer) use ($now) {
                return $offer->status == Status::ENABLE
                    && $offer->start_at <= $now
                    && $offer->end_at >= $now;
            })
            : $this->offers()?->running()->orderBy('priority')->first();

        $campaign = $this->relationLoaded('campaigns')
            ? $this->campaigns->first(function ($campaign) use ($now) {
                return $campaign->status == Status::ENABLE
                    && $campaign->start_at <= $now
                    && $campaign->end_at >= $now;
            })
            : $this->campaigns()?->running()->orderBy('start_at', 'asc')->first();

        if ($offer) {
            if ($offer->isFixed()) {
                return $this->regular_price - $offer->amount;
            } else {
                $discount = ($this->regular_price * $offer->amount) / 100;
                return max(0, $this->regular_price - $discount);
            }
        }

        if ($campaign) {
            if ($campaign->isFixed()) {
                return $this->regular_price - $campaign->amount;
            } else {
                $discount = ($this->regular_price * $campaign->amount) / 100;
                return max(0, $this->regular_price - $discount);
            }
        }

        if ($this->isOnSale()) {
            return $this->sale_price;
        }

        return $this->regular_price;
    }

    public function isSimple()
    {
        return $this->product_type == Status::PRODUCT_SIMPLE;
    }

    public function isVariable()
    {
        return $this->product_type == Status::PRODUCT_VARIABLE;
    }

    public function isExternal()
    {
        return $this->product_type == Status::PRODUCT_EXTERNAL;
    }

    public function isGrouped()
    {
        return $this->product_type == Status::PRODUCT_GROUPED;
    }

    public function review()
    {
        return $this->hasOne(ProductReview::class)->where('user_id', auth()->id());
    }

    public function showCategories($limit = null)
    {
        if (!blank($this->categories)) {
            $productCategories = $this->categories->take($limit)->pluck('name')->toArray();
            return implode(', ', $productCategories);
        }
        return trans('N/A');
    }

    public function trackInventory()
    {
        return $this->inventory_type == Status::TRACK_INVENTORY;
    }

    public function doNotTrackInventory()
    {
        return $this->inventory_type == Status::DONT_TRACK_INVENTORY;
    }


    public function scopeActive($query)
    {
        $query->where('status', Status::ENABLE)->where(function ($q) {
            $q->whereDoesntHave('categories')
                ->orWhereHas('categories', function ($cat) {
                    $cat->where('status', Status::ENABLE);
                });
        });

        $query->where(function ($q) {
            $q->where('inventory_type', Status::DONT_TRACK_INVENTORY)
                ->orWhere(function ($q2) {
                    $q2->where('inventory_type', Status::TRACK_INVENTORY)
                        ->where(function ($q3) {
                            $q3->where('low_stock_activity', '!=', Status::LOW_STOCK_UNPUBLISH_PRODUCT)
                                ->orWhere(function ($q4) {
                                    $q4->where('low_stock_activity', Status::LOW_STOCK_UNPUBLISH_PRODUCT)
                                        ->whereColumn('stock_quantity', '>', 'min_stock_quantity');
                                });
                        });
                });
        });

        return $query;
    }
}
