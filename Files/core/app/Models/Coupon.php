<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use GlobalStatus;

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'coupon_category');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'coupon_product');
    }

    public function scopeDiscountTypePercent($query)
    {
        return $query->where('discount_type', Status::COUPON_DISCOUNT_PERCENT);
    }

    public function scopeDiscountTypeFixedCart($query)
    {
        return $query->where('discount_type', Status::COUPON_DISCOUNT_FIXED_CART);
    }

    public function scopeDiscountTypeFixedProduct($query)
    {
        return $query->where('discount_type', Status::COUPON_DISCOUNT_FIXED_PRODUCT);
    }

    public function getDiscountTypeBadgeAttribute()
    {
        if ($this->discount_type == Status::COUPON_DISCOUNT_FIXED_PRODUCT) {
            return '<div class="badge badge--success mb-2">' . trans('Fixed per Product') . '</div>';
        } else if ($this->discount_type == Status::COUPON_DISCOUNT_FIXED_CART) {
            return '<div class="badge badge--info mb-2">' . trans('Fixed Cart') . '</div>';
        } else if ($this->discount_type == Status::COUPON_DISCOUNT_PERCENT) {

            return '<div class="badge badge--dark mb-2">' . trans('Percent Cart') . '</div>';
        }
    }
}
