<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class ShippingZone extends Model
{
    use GlobalStatus;

    public function rates()
    {
        return $this->hasMany(ShippingRate::class, 'shipping_zone_id');
    }

}
