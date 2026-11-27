<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class ShippingRate extends Model
{
    use GlobalStatus;

    public function supportCod()
    {
        return $this->is_cod == Status::YES;
    }

    public function zone()
    {
        return $this->belongsTo(ShippingZone::class, 'shipping_zone_id');
    }

    public function method()
    {
        return $this->belongsTo(ShippingMethod::class, 'shipping_method_id');
    }

    public function getSupportsCODBadge()
    {
        if ($this->is_cod) {
            return '<span class="badge badge--success">' . trans('Yes') . '</span>';
        } else {
            return '<span class="badge badge--primary">' . trans('No') . '</span>';
        }
    }
}
