<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;
use App\Constants\Status;

class Campaign extends Model
{
    use GlobalStatus;

    public function products()
    {
        return $this->belongsToMany(Product::class, 'campaign_product');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'campaign_category');
    }

    public function scopeActive($query)
    {
        return $query->where('status', Status::ENABLE);
    }

    public function scopeRunning($query)
    {
        return $query->active()
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now());
    }

    public function isFixed()
    {
        return $this->discount_type == Status::OFFER_FIXED;
    }

    public function isPercentage()
    {
        return $this->discount_type == Status::OFFER_PERCENT;
    }

    public function showOfferAmount()
    {
        if ($this->isFixed()) {
            return showAmount($this->amount);
        } elseif ($this->isPercentage()) {
            return getAmount($this->amount) . '%';
        }
    }

    public function getDiscountTypeBadgeAttribute()
    {
        if ($this->discount_type == Status::OFFER_FIXED) {
            return '<div class="badge badge--success mb-2">' . trans('Fixed') . '</div>';
        } else if ($this->discount_type == Status::OFFER_PERCENT) {
            return '<div class="badge badge--info mb-2">' . trans('Percent') . '</div>';
        }
    }
}
