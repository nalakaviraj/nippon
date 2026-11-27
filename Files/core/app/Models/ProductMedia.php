<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductMedia extends Model
{
    protected $table = 'product_media';

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeMain($query)
    {
        return $query->where('is_main', 1)->whereNull('video_link');
    }

    public function scopeNotMain($query)
    {
        return $query->where('is_main', 0)->whereNull('video_link');
    }

    public function scopeVideoLink($query)
    {
        return $query->whereNotNull('video_link');
    }

    public function scopeForVariants($query)
    {
        return $query->where('for_variant', 1);
    }

}
