<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model {
    use GlobalStatus;

    protected $casts = [
        'seo_content' => 'object'
    ];

    public function products() {
        return $this->hasMany(Product::class);
    }
}
