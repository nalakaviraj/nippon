<?php

namespace App\Ecommerce\Cart;

use App\Constants\Status;
use App\Ecommerce\Marketing\Offer\OfferManager;
use App\Models\AttributeValue;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\ShippingRate;
use App\Models\Wishlist;
use Exception;
use Illuminate\Support\Facades\Auth;

class CartManager
{
    public function syncCartItemsAfterLogin($guestSessionId = null)
    {
        $userId = Auth::id();

        if (!$userId) {
            return;
        }

        $sessionId = $guestSessionId ?: session()->getId();

        if (!$sessionId) {
            return;
        }

        $guestItems = Cart::where('session_id', $sessionId)->get();

        foreach ($guestItems as $guestItem) {
            $guestItem->user_id    = $userId;
            $guestItem->session_id = null;
            $guestItem->save();
        }
    }

    public function clearCart($user = null, $guest = null)
    {
        if ($user) {
            Cart::where('user_id', $user->id)->delete();
        } else {
            Cart::where('session_id', $guest->session_id)->delete();
        }
    }

    public function getCartItem($productId, $variationId = null)
    {
        return collect($this->getItems())->first(function ($item) use ($productId, $variationId) {
            return $item['product_id'] == $productId &&
                ($variationId === null || $item['variation_id'] == $variationId);
        });
    }


    /**
     * Add product(s) to user or guest cart
     * @param mixed $slug
     * @param array $attributeValues
     * @param int $quantity default to 1 and min qty is 1
     * @param mixed $single is this coming from product card or not, if so and product is not simple then redirect them to product details
     *  @throws \Exception
     * @return array{count: int, item: Cart}
     */
    public function add($slug, array $attributeValues = [], $quantity = 1, $single = false): array
    {
        $product = Product::active()
            ->with('attributes', 'attributes.values', 'stockUnit', 'variations', 'variations.attributeValues')
            ->where('slug', $slug)
            ->first();
        
        if (!$product) {
            throw new Exception(__('No product found'));
        }

        if($quantity < 1) {
            throw new Exception(__('Minimum quantity is 1'));
        }

        if ($product->isSimple()) {
            $disabledProduct = $product->stock_quantity <= $product->min_stock_quantity && $product->low_stock_activity != \App\Constants\Status::LOW_STOCK_NOTHING;
            if ($disabledProduct) {
                throw new Exception(__('The product is not available to purchase'));
            }
        }

        if($single && !$product->isSimple()) {
            return [
                'success'      => false,
                'redirect_url' => route('product.details', $product->slug),
            ];
        }

        $variation = null;
        $attrs = array_map('intval', $attributeValues);
        sort($attrs);

        if (empty($attrs)) {
            $defaultValues = AttributeValue::where('is_pre_selected', 1)
            ->whereHas('attribute', function ($query) use ($product) {
                $query->whereHas('productAttributes', function ($q1) use ($product) {
                    $q1->whereHas('product', function ($q2) use ($product) {
                        $q2->where('id', $product->id);
                    });
                });
            })->get()->pluck('id')->flatten()->toArray();
            $attrs = array_map('intval', $defaultValues);
            sort($attrs);
        }

        $encodedAttr = !empty($attrs) ? json_encode($attrs) : null;

        if ($product->isVariable() && !empty($attributeValues)) {

            $variation = ProductVariation::where('product_id', $product->id)
                ->where('attribute_values', $encodedAttr)
                ->first();

            $disabledVariant = $variation->stock_quantity <= $variation->min_stock_quantity && $variation->low_stock_activity != \App\Constants\Status::LOW_STOCK_NOTHING;
            if ($disabledVariant) {
                throw new Exception(__('The product variant is not available to purchase'));
            }
            
            $existingItem = $this->getCartItem($product->id,$variation->id);
            $totalQty = $quantity;
            if ($existingItem) {
                $totalQty += $existingItem['quantity'];
            }

            if (!$variation) {
                throw new \Exception('Invalid variation selected');
            }
            
            if($variation->min_cart_quantity > 0 && $totalQty < $variation->min_cart_quantity) {
                throw new \Exception('Minimum cart quantity for this item is ' . $variation->min_cart_quantity .' '. $product->stockUnit?->name ?? '');
            }

            if($variation->max_cart_quantity > 0 && $totalQty > $variation->max_cart_quantity) {
                throw new \Exception('Maximum cart quantity for this item is ' . $variation->max_cart_quantity .' '. $product->stockUnit?->name ?? '');
            }
        } else {

            $existingItem = $this->getCartItem($product->id);
            $existingQty = $existingItem ? $existingItem['quantity'] : 0;
            $totalQty = $existingQty + $quantity;

            if ($product->min_cart_quantity > 0 && $totalQty < $product->min_cart_quantity) {
                throw new \Exception('Minimum cart quantity for this item is ' . $product->min_cart_quantity . ' ' . $product->stockUnit?->name);
            }

            if ($product->max_cart_quantity > 0 && $totalQty > $product->max_cart_quantity) {
                throw new \Exception('Maximum cart quantity for this item is ' . $product->max_cart_quantity . ' ' . $product->stockUnit?->name);
            }
        }

        $offerManager = new OfferManager($product);
        $offerManager->getBestOfferFor();
        $priceData = $offerManager->getPriceAfterOffer($variation);

        $stockQty       = $variation ? $variation->stock_quantity : $product->stock_quantity;
        $allowBackorder = $variation ? $variation->allow_backorder : $product->allow_backorder;
        $trackInventory = $variation ? $variation->trackInventory() : $product->trackInventory();

        if ($trackInventory && $allowBackorder == 0 && $quantity > $stockQty) {
            throw new \Exception('Requested quantity not available in stock');
        }

        $userId = Auth::id();
        $sessionId = $userId ? null : session()->getId();

        $cartItem = Cart::where(function ($query) use ($userId, $sessionId) {
            $userId ? $query->where('user_id', $userId) : $query->where('session_id', $sessionId);
        })
            ->where('product_id', $product->id)
            ->where('variation_id', $variation?->id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity       += $quantity;
            $cartItem->price           = $priceData['final_price'];
            $cartItem->original_price  = $priceData['original_price'];
            $cartItem->offer_discount  = $priceData['offer_discount'];
            $cartItem->offer_id        = $priceData['offer_id'] ?? null;
            $cartItem->save();
        } else {
            $cartItem                       = new Cart();
            $cartItem->user_id              = $userId;
            $cartItem->session_id           = $sessionId;
            $cartItem->product_id           = $product->id;
            $cartItem->variation_id         = $variation?->id;
            $cartItem->variation_attributes = $variation ? json_encode($variation->attribute_values) : $encodedAttr;
            $cartItem->quantity             = $quantity;
            $cartItem->price                = $priceData['final_price'];
            $cartItem->original_price       = $priceData['original_price'];
            $cartItem->offer_discount       = $priceData['offer_discount'];
            $cartItem->offer_id             = $priceData['offer_id'] ?? null;
            $cartItem->save();
        }

        $cartCount = Cart::where(function ($query) use ($userId, $sessionId) {
                $userId
                    ? $query->where('user_id', $userId)
                    : $query->where('session_id', $sessionId);
            })
            ->count();

        return [
            'item' => $cartItem,
            'count' => $cartCount,
            'cartSummary'=>$this->getCartSummary()
        ];
    }

    public function itemsCount(){
        return count($this->getItems());
    }

    public function getItems()
    {
        $userId    = Auth::id();
        $sessionId = $userId ? null : session()->getId();

        $cartItems = Cart::with([
            'product:id,name,slug,tax_class,tax_status',
            'product.categories',
            'product.tax',
            'product.media' => function ($query) {
                $query->main()->where('for_variant', 0);
            },
            'variation',
        ])
            ->where(function ($query) use ($userId, $sessionId) {
                $userId
                    ? $query->where('user_id', $userId)
                    : $query->where('session_id', $sessionId);
            })
            ->get();

        return $cartItems->map(function ($item) use ($userId, $sessionId) {
            $variations = null;
            if ($item->variation) {
                $variations = $item->variation?->attribute_value_models->mapWithKeys(function ($attributeValue) {
                    return literal(...[
                        $attributeValue->attribute->name => $attributeValue->name
                    ]);
                });
            }else{
                $ids = json_decode($item->variation_attributes, true) ?? [];
                $variations = AttributeValue::whereIn('id', $ids)->get()->mapWithKeys(function ($attributeValue) {
                    return literal(...[
                        $attributeValue->attribute->name => $attributeValue->name
                    ]);
                });
            }

            $wishlist = $userId ? Wishlist::where('user_id', $userId) : Wishlist::where('session_id', $sessionId);
            $hasWishlist = $wishlist->where('product_id',$item->product_id)->exists();

            return [
                'id'             => $item->id,
                'variation'      => $item->variation,
                'variation_id'   => $item->variation?->id ?? null,
                'has_wishlist'   => $hasWishlist,
                'product'        => $item->product,
                'product_id'     => $item->product_id,
                'product_image'  => getImageSrc('product', $item->product->main_image ?? ''),
                'product_name'   => $item->product->name ?? null,
                'product_slug'   => $item->product->slug ?? null,
                'thumbnail'      => $item->product->thumbnail ?? null,
                'variation_id'   => $item->variation_id,
                'quantity'       => $item->quantity,
                'price'          => $price = $item->price,
                'original_price' => $item->original_price,
                'offer_discount' => $item->offer_discount,
                'offer_id'       => $item->offer_id,
                'variation_attributes'=> $item->variation_attributes,
                'tax_name'       => $item->product?->tax?->name ?? null,
                'tax_rate'       => $taxRate = $item->product?->tax?->rate ?? 0,
                'tax_amount'     => $taxAmount = ($price * $taxRate) / 100 ?? 0,
                'after_tax'      => $price = ($item->product?->tax && $item->product?->tax_status == 'taxable') ? $price + $taxAmount : $price,
                'subtotal'       => $price * $item->quantity,
                'created_at'     => $item->created_at->toDateTimeString(),
                'variations'     => $variations
            ];
        })->toArray();
    }

    private function getCartItems($onlyProducts = false, $onlyCategories = false)
    {
        $userId = auth()->id();
        $sessionId = $userId ? null : session()->getId();

        $cartQuery = Cart::with([
            'product:id,name,slug,tax_class,tax_status',
            'product.categories',
            'product.tax',
            'product.media' => function ($query) {
                $query->main()->where('for_variant', 0);
            },
            'variation'
        ]);

        $cartQuery->where(function ($query) use ($userId, $sessionId) {
            $userId
                ? $query->where('user_id', $userId)
                : $query->where('session_id', $sessionId);
        });

        $cartItems = $cartQuery->get();

        if ($onlyProducts) {
            return $cartItems->pluck('product')->filter()->unique('id')->values();
        }

        if ($onlyCategories) {
            $categoryIds = $cartItems
                ->pluck('product')
                ->filter()
                ->pluck('category_id')
                ->unique()
                ->values();

            return \App\Models\Category::whereIn('id', $categoryIds)->get();
        }

        return $cartItems;
    }

    public function isEmpty(){
        return blank($this->getCartItems());
    }

    public function getCartSummary()
    {
        $cartItems          = $this->getCartItems();
        $cartCount          = count($cartItems);
        $subtotal           = 0;
        $totalOfferDiscount = 0;
        $totalItems         = 0;
        $totalTax           = 0;

        foreach ($cartItems as $item) {
            $price = $item->price;
            $quantity = $item->quantity;
            $tax = $item->product->tax;
            $taxRate = $tax?->rate ?? 0;
            $taxAmount = $item->product->tax_status == 'taxable' ? ($price * $taxRate) / 100 : 0;
            $totalTax += $taxAmount * $quantity;
            $afterTax = $price + $taxAmount;
            $subtotal           += $afterTax * $quantity;
            $totalOfferDiscount += $item->offer_discount * $item->quantity;
            $totalItems         += $item->quantity;
        }

        $discount = app('ecommerce.engine')->couponManager->appliedCoupon()?->discount_amount ?? 0;

        $shippingRateId = session()->get('shipping_rate_id');
        $shippingRate = ShippingRate::find($shippingRateId);

        return literal(
            shipping_method_id: $shippingRate?->shipping_method_id ?? null,
            shipping_charge: $shippingRate?->amount ?? null,
            discount: $discount,
            cart_count: $cartCount,
            total_items: $totalItems,
            subtotal: $subtotal,
            total_offer_discount: 0, // no need to show it here in the view
            total_tax: $totalTax,
            payable: $subtotal - $discount + $shippingRate?->amount ?? 0,
        );
    }

    public function getProducts()
    {
        return $this->getCartItems(true);
    }

    public function getCategories()
    {
        return $this->getCartItems(false, true);
    }

    public function update($cartId, $qty)
    {
        $cartItem = Cart::with('product', 'variation')->findOrFail($cartId);

        $product   = $cartItem->product;
        $variation = $cartItem->variation;

        $stockQty       = $variation ? $variation->stock_quantity : $product->stock_quantity;
        $allowBackorder = $variation ? $variation->allow_backorder : $product->allow_backorder;
        $trackInventory = $variation ? $variation->trackInventory() : $product->trackInventory();

        if ($variation) {
            if ($variation->min_cart_quantity > 0 && $qty < $variation->min_cart_quantity) {
                throw new \Exception('Minimum cart quantity for this item is ' . $variation->min_cart_quantity . ' ' . $product->stockUnit?->name ?? '');
            }

            if ($variation->max_cart_quantity > 0 && $qty > $variation->max_cart_quantity) {
                throw new \Exception('Maximum cart quantity for this item is ' . $variation->max_cart_quantity . ' ' . $product->stockUnit?->name ?? '');
            }
        } else {
            if ($product->min_cart_quantity > 0 && $qty < $product->min_cart_quantity) {
                throw new \Exception('Minimum cart quantity for this item is ' . $product->min_cart_quantity . ' ' . $product->stockUnit?->name ?? '');
            }

            if ($product->max_cart_quantity > 0 && $qty > $product->max_cart_quantity) {
                throw new \Exception('Maximum cart quantity for this item is ' . $product->max_cart_quantity . ' ' . $product->stockUnit?->name ?? '');
            }
        }

        if ($trackInventory && !$allowBackorder && $qty > $stockQty) {
            throw new \Exception('Requested quantity exceeds available stock.');
        }

        $offerManager = new OfferManager($product);
        $offerManager->getBestOfferFor();
        $priceData = $offerManager->getPriceAfterOffer($variation);

        $cartItem->quantity        = $qty;
        $cartItem->price           = $priceData['final_price'];
        $cartItem->original_price  = $priceData['original_price'];
        $cartItem->offer_discount  = $priceData['offer_discount'];
        $cartItem->offer_id        = $priceData['offer_id'] ?? null;
        $cartItem->save();

        return [
            'item'    => $this->getCartItem($product->id),
            'summary' => $this->getCartSummary(),
        ];
    }


    public function remove($cartId)
    {
        $cartItem = Cart::findOrFail($cartId);
        $cartItem->delete();
        
        app('ecommerce.engine')->couponManager->removeCoupon();

        return [
            'summary' => $this->getCartSummary(),
        ];
    }

    public function shippingRates($zoneId = null)
    {
        $subtotal = $this->getCartSummary()?->subtotal ?? 0;

        $shippingRates = ShippingRate::active()
            ->when($zoneId, function ($query) use ($zoneId) {
                $query->where('shipping_zone_id', $zoneId);
            })
            ->where(function ($query) use ($subtotal) {
                $query->where(function ($q) use ($subtotal) {
                    $q->where('min_order_amount', '<=', $subtotal)
                        ->where(function ($inner) use ($subtotal) {
                            $inner->where('max_order_amount', '>=', $subtotal)
                                ->orWhere('max_order_amount', 0);
                        });
                });
            })
            ->with(['method', 'zone'])
            ->get();

        return $shippingRates;
    }
}
