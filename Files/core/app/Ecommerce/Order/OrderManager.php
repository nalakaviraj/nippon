<?php

namespace App\Ecommerce\Order;

use App\Constants\Status;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CouponUsage;
use App\Models\StockLog;

class OrderManager {
    public function createOrder($items, $summary, $guest = null, $user = null, $cod = false, $shippingData) {
        $couponManager = app('ecommerce.engine')->couponManager;
        $cartManager   = app('ecommerce.engine')->cartManager;
        $appliedCoupon = $couponManager->appliedCoupon();
        $coupon = Coupon::where('code', $appliedCoupon?->code ?? '')->active()->first();

        $order                     = new Order();
        $order->discount           = $appliedCoupon?->discount_amount ?? 0;
        $order->subtotal           = $summary->subtotal;
        $order->shipping_charge    = $summary->shipping_charge;
        $order->total_tax          = $summary->total_tax;
        $order->total              = $summary->payable;
        $order->shipping_method_id = $summary->shipping_method_id;
        $order->user_id            = $user?->id ?? 0;
        $order->coupon_id          = $appliedCoupon?->id ?? 0;
        $order->guest_id           = $guest?->id ?? 0;
        $order->cod                = $cod;
        $order->status             = Status::ORDER_PENDING;
        $order->shipping_address   = $shippingData;
        $order->save();

        foreach ($items as $item) {
            $orderItem               = new OrderItem();
            $orderItem->order_id     = $order->id;
            $orderItem->product_id   = $item['product_id'];
            $orderItem->variation_id = $item['variation_id'];
            $orderItem->quantity     = $item['quantity'];
            $orderItem->price        = $item['price'];
            $orderItem->subtotal     = $item['subtotal'];
            $orderItem->total_tax     = $item['tax_amount'] * $item['quantity'];
            $orderItem->attribute_values = $item['variation_attributes'];
            $orderItem->save();
        }

        if ($coupon) {
            $usageQuery = CouponUsage::where('coupon_id', $coupon->id)
                ->where('user_id', $user?->id ?? 0);

            $usage = $usageQuery->latest('id')->first();

            if ($usage) {
                $usage->order_id = $order->id;
                $usage->save();
            } else {
                $usage = new CouponUsage();
                $usage->coupon_id = $coupon->id;
                $usage->user_id = $user?->id ?? 0;
                $usage->order_id = $order->id;
                $usage->save();
            }
        }

        $couponManager->removeCoupon(false);
        $cartManager->clearCart($user, $guest);

        session()->remove('shipping_rate_id');
        session()->forget('guestId');

        $this->stockLog($order);

        return $order;
    }

    public function counterWidgets($userId = null) {
        $orders = Order::query();

        if ($userId) $orders->where('user_id', $userId);

        $widget['order_total']      = (clone $orders)->count();
        $widget['order_pending']    = (clone $orders)->pending()->count();
        $widget['order_processing'] = (clone $orders)->processing()->count();
        $widget['order_delivered']  = (clone $orders)->delivered()->count();
        $widget['order_cancelled']  = (clone $orders)->cancelled()->count();
        $widget['order_paid']       = (clone $orders)->paid()->count();
        $widget['order_cod']        = (clone $orders)->cod()->count();
        $widget['order_unpaid']     = (clone $orders)->unpaid()->count();

        return $widget;
    }

    public function stockLog($order, $type = '-') {
        foreach ($order->orderItems as $item) {
            $product   = $item->product;
            $variation = $item->variation;

            $changeQty = $type === '-' ? -$item->quantity : $item->quantity;

            if ($variation) {
                if ($variation->stock_quantity !== null && $variation->trackInventory()) {
                    if (!$variation->allow_backorder && $variation->stock_quantity < $item->quantity && $type == '-') {
                        throw new \Exception("Stock mismatch for variation ID {$variation->id}");
                    }

                    $variation->stock_quantity += $changeQty;
                    $variation->save();

                    $stockLog                       = new StockLog();
                    $stockLog->product_id           = $product->id;
                    $stockLog->product_variation_id = $variation->id;
                    $stockLog->order_id             = $order->id;
                    $stockLog->change_quantity      = $changeQty;
                    $stockLog->post_quantity        = $variation->stock_quantity;
                    $stockLog->remark               = $type === '-' ? 'Deducted on processing' : 'Restocked';
                    $stockLog->description          = "Stock {$type} {$item->quantity} for variation ID {$variation->id}";
                    $stockLog->save();
                }
            } else {
                if ($product->stock_quantity !== null && $product->trackInventory() && $type == '-') {
                    if (!$product->allow_backorder && $product->stock_quantity < $item->quantity) {
                        throw new \Exception("Stock mismatch for product ID {$product->id}");
                    }

                    $product->stock_quantity += $changeQty;
                    $product->save();

                    $stockLog                       = new StockLog();
                    $stockLog->product_id           = $product->id;
                    $stockLog->product_variation_id = null;
                    $stockLog->order_id             = $order->id;
                    $stockLog->change_quantity      = $changeQty;
                    $stockLog->post_quantity        = $product->stock_quantity;
                    $stockLog->remark               = $type === '-' ? 'Deducted on processing' : 'Restocked';
                    $stockLog->description          = "Stock {$type} {$item->quantity} for product ID {$product->id}";
                    $stockLog->save();
                }
            }
        }
    }

    public function track($orderNumber) {
        $order = Order::where('order_number', $orderNumber)->first();

        if (!$order) {
            throw new \Exception(__('No order found with this number'));
        }

        $notify[] = ['Order track'];

        return responseSuccess('track_order', $notify, [
            'status'         => $order->status,
            'payment_status' => $order->payment_status
        ]);
    }
}
