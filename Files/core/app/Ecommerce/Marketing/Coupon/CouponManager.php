<?php

namespace App\Ecommerce\Marketing\Coupon;

use App\Constants\Status;
use App\Models\Coupon;
use App\Ecommerce\Cart\CartManager;
use App\Models\CouponUsage;
use App\Models\Guest;
use Carbon\Carbon;

class CouponManager
{
    private function guest()
    {
        $guestId = session()->get('guestId');

        return Guest::where('id', $guestId)->first();
    }


    public function apply($code)
    {
        $coupon = Coupon::where('code', $code)->active()->first();

        if (!$coupon) {
            throw new \Exception('No coupon found');
        }

        if (Carbon::parse($coupon->expiry_date)->isPast()) {
            throw new \Exception('Coupon has expired');
        }

        $user    = auth()->user();

        if ($coupon->limit_per_customer > 0) {
            if (!$user) {
                throw new \Exception('You need to be a authorized user to use this coupon');
            }
        }

        $cart    = new CartManager();
        $summary = (array) $cart->getCartSummary();
        $items   = $cart->getItems();

        $allowedProductsCount = $coupon->products()->count();
        $allowedCategoriesCount = $coupon->categories()->count();

        $eligibleOnly = false;
        $eligibleProductIds = collect();

        if ($allowedProductsCount > 0) {
            $eligibleOnly = true;
            $eligibleProductIds = $eligibleProductIds->merge(
                $this->restrictByProducts($cart, $coupon)
            );
        }

        if ($allowedCategoriesCount > 0) {
            $eligibleOnly = true;
            $eligibleProductIds = $eligibleProductIds->merge(
                $this->restrictByCategories($cart, $coupon)
            );

        }

        if (!$eligibleOnly) {
            $eligibleProductIds = collect(array_column($items, 'product_id'));
        }

        if ($coupon->exclude_sale_items) {
            $eligibleProductIds = $eligibleProductIds->filter(function ($productId) use ($items) {
                foreach ($items as $item) {
                    if ($item['product_id'] == $productId) {
                        if (isset($item['variation']) && $item['variation']->isOnSale())
                            return false;
                        if ($item['product']->isOnSale())
                            return false;
                    }
                }
                return true;
            });
        }


        if ($coupon->exclude_offers) {
            $eligibleProductIds = $eligibleProductIds->filter(function ($productId) use ($items) {
                foreach ($items as $item) {
                    if ($item['product_id'] == $productId) {
                        if (isset($item['variation']) && $item['variation']->isOnOffer())
                            return false;
                        if ($item['product']->isOnOffer())
                            return false;
                    }
                }
                return true;
            });
        }

        $uniqueProductIds = $eligibleProductIds->unique()->values()->toArray();
        $eligibleSubtotal = 0;

        foreach ($items as $item) {
            if (in_array($item['product_id'], $uniqueProductIds)) {
                $eligibleSubtotal += $item['subtotal'];
            }
        }

        if(blank($uniqueProductIds)) {
            throw new \Exception('No eligible product in your cart to use this coupon');
        }

        if ($user && $coupon->limit_per_customer > 0) {
            $totalUsedByUser = CouponUsage::where('user_id', $user->id)->where('coupon_id', $coupon->id)->count();

            if ($totalUsedByUser >= $coupon->limit_per_customer) {
                throw new \Exception('This coupon has already been used the maximum number of times by you');
            }
        }

        if ($coupon->limit_per_coupon > 0 && $coupon->total_uses >= $coupon->limit_per_coupon) {
            throw new \Exception("This coupon has already reached its usage limit");
        }

        if ($coupon->minimum_spend > 0 && $summary['subtotal'] < $coupon->minimum_spend) {
            throw new \Exception("Minimum spend of " . showAmount($coupon->minimum_spend) . " required to apply this coupon.");
        }

        if ($coupon->maximum_spend > 0 && $summary['subtotal'] > $coupon->maximum_spend) {
            throw new \Exception("You can not spend more than " . showAmount($coupon->maximum_spend) . " to apply this coupon.");
        }

        $discountAmount = 0;

        switch ($coupon->discount_type) {
            case Status::COUPON_DISCOUNT_PERCENT:
                $discountAmount = ($eligibleSubtotal * $coupon->amount) / 100;
                break;

            case Status::COUPON_DISCOUNT_FIXED_CART:
                if ($eligibleOnly && $eligibleSubtotal == 0) {
                    throw new \Exception("This coupon is not valid for any products in your cart");
                }
                $discountAmount = $coupon->amount;
                break;

            case Status::COUPON_DISCOUNT_FIXED_PRODUCT:
                foreach ($items as $item) {
                    if (in_array($item['product_id'], $uniqueProductIds)) {
                        $discountAmount += $coupon->amount * $item['quantity'];
                    }
                }
                break;
        }

        if ($coupon->discount_type == Status::COUPON_DISCOUNT_PERCENT && floatval($coupon->max_discount)) {
            $discountAmount = min($discountAmount, floatval($coupon->max_discount));
        }

        $coupon->total_uses += 1;
        $coupon->save();

        if ($coupon && $user) {
            $couponUsage = new CouponUsage();
            $couponUsage->user_id = $user->id;
            $couponUsage->coupon_id = $coupon->id;
            $couponUsage->save();
        }

        session()->put('applied_coupon', [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'discount_amount' => $discountAmount,
            'type' => $coupon->discount_type,
        ]);

        return [
            'valid' => true,
            'coupon_id' => $coupon->id,
            'discount_amount' => getAmount($discountAmount, 2),
            'new_payable' => max(0, $summary['subtotal'] - $discountAmount),
            'message' => 'Coupon applied successfully',
        ];
    }

    private function restrictByProducts($cart, $coupon)
    {
        $cartProductIds = $cart->getProducts()->pluck('id')->toArray();
        $couponProductIds = $coupon->products->pluck('id')->toArray();

        return array_intersect($cartProductIds, $couponProductIds);
    }

    private function restrictByCategories($cart, $coupon)
    {
        $cartItems = collect($cart->getItems());
        $couponCategoryIds = $coupon->categories->pluck('id')->toArray();

        return $cartItems->filter(function ($item) use ($couponCategoryIds) {
            if (!isset($item['product']) || !$item['product'] instanceof \App\Models\Product) {
                return false;
            }

            return $item['product']->categories
                ->pluck('id')
                ->intersect($couponCategoryIds)
                ->isNotEmpty();
        })->pluck('product_id')->unique()->toArray();
    }


    public function removeCoupon($decrease = true)
    {
        $sessionCoupon = session('applied_coupon');
        if (!$sessionCoupon) {
            return;
        }
        if ($decrease) {
            $coupon = Coupon::where('code', $sessionCoupon['code'])->active()->first();
            if (!$coupon) {
                throw new \Exception('No coupon found');
            }
            
            $coupon->total_uses -= 1;
            $coupon->save();
        }
        session()->remove('applied_coupon');

        return true;
    }

    public function appliedCoupon()
    {
        return literal(...session()->get('applied_coupon', []));
    }
}
