<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use GlobalStatus;

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orderItems()
    {
        return $this->hasManyThrough(OrderItem::class, Product::class)
            ->whereHas('order', function ($query) {
                $query->delivered();
            });
    }
}
