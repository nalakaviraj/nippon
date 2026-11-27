<?php

namespace App\Models;

use App\Constants\Status;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (!$order->order_number) {
                $lastId = self::max('id') ?? 0;
                $nextId = $lastId + 1;
                $prefix = gs('order_number_prefix');
                $order->order_number = $prefix . '-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
            }
        });
    }

    protected $casts = ['shipping_address' => 'object'];

    public function scopeReturned($query)
    {
        return $query->where('status', Status::ORDER_RETURNED);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function deposit()
    {
        return $this->hasOne(Deposit::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', Status::ORDER_PENDING);
    }

    public function scopeDispatched($query)
    {
        return $query->where('status', Status::ORDER_DISPATCHED);
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', Status::ORDER_DELIVERED);
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', Status::YES);
    }

    public function scopeUnpaid($query)
    {
        return $query->where('payment_status', Status::ORDER_PAID);
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', Status::ORDER_PROCESSING);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', Status::ORDER_DELIVERED);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', Status::ORDER_CANCELLED);
    }

    public function scopeCod($query)
    {
        return $query->where('cod', Status::YES);
    }

    public function isCod()
    {
        return $this->cod == 1;
    }

    public function isPaid()
    {
        return $this->payment_status == Status::ORDER_PAID;
    }

    public function forGuest()
    {
        return $this->guest_id != null || $this->guest_id != 0;
    }

    public function getPaymentViaAttribute()
    {
        if ($this->cod) {
            return 'COD';
        }

        return $this?->deposit?->gateway?->name ?? '';
    }

    public function getGuestOrNotBadgeAttribute()
    {
        if ($this->forGuest()) {
            return '<div class="badge badge--primary">' . trans('Yes') . '</div>';
        } else {
            return '<div class="badge badge--success">' . trans('No') . '</div>';
        }
    }

    public function getPaymentStatusBadgeAttribute()
    {
        if ($this->isPaid()) {
            return '<div class="badge badge--success">' . trans('Paid') . '</div>';
        } else {
            return '<div class="badge badge--danger">' . trans('Unpaid') . '</div>';
        }
    }

    public function getStatusBadgeAttribute()
    {
        if ($this->status == Status::ORDER_PENDING) {
            $class = 'warning';
            $text = 'Pending';
        } elseif ($this->status == Status::ORDER_PROCESSING) {
            $class = 'primary';
            $text = 'Processing';
        } elseif ($this->status == Status::ORDER_DISPATCHED) {
            $class = 'success';
            $text = 'Dispatched';
        } elseif ($this->status == Status::ORDER_DELIVERED) {
            $class = 'success';
            $text = 'Delivered';
        } elseif ($this->status == Status::ORDER_CANCELLED) {
            $class = 'danger';
            $text = 'Cancelled';
        } elseif ($this->status == Status::ORDER_RETURNED) {
            $class = 'danger';
            $text = 'Returned';
        }
        return "<span class='badge badge--$class'>" . trans($text) . "</span>";
    }
}
