<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductReviewReply extends Model
{
    protected $table = 'product_review_replies';

    protected $casts = [
        'images' => 'array'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}
