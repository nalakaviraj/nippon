<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    use GlobalStatus;

    protected $casts = [
        'images' => 'array'
    ];

    public function productReviewReply()
    {
        return $this->hasOne(ProductReviewReply::class, 'product_review_id');
    }

    public function badgeData()
    {
        $html = '';
        if ($this->status == Status::ENABLE) {
            $html = '<span class="badge badge--success">' . trans('Approved') . '</span>';
        } else if ($this->status == Status::DISABLE) {
            $html = '<span class="badge badge--warning">' . trans('Pending') . '</span>';
        } else {
            $html = '<span class="badge badge--danger">' . trans('Rejected') . '</span>';
        }

        return $html;
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', Status::REVIEW_APPROVED);
    }
}
