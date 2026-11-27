<?php

namespace App\Ecommerce\Product\Store;

use App\Models\ProductUpSell;
use App\Models\ProductGrouped;
use App\Models\ProductCrossSell;

class LinkedProductStore extends StoreManager
{
    public function getData($request, $product)
    {
        $submittedUpSellIds = array_filter($request->up_sell_product_id ?? []);
        $existingUpSells    = ProductUpSell::where('product_id', $product->id)->get();

        foreach ($existingUpSells as $existing) {
            if (!in_array($existing->up_sell_product_id, $submittedUpSellIds)) {
                $existing->delete();
            }
        }

        foreach ($submittedUpSellIds as $upSellProductId) {
            $upSell = ProductUpSell::firstOrNew([
                'product_id'         => $product->id,
                'up_sell_product_id' => $upSellProductId,
            ]);

            $upSell->save();
        }

        $submittedCrossSellIds = array_filter($request->cross_sell_product_id ?? []);
        $existingCrossSells    = ProductCrossSell::where('product_id', $product->id)->get();

        foreach ($existingCrossSells as $existing) {
            if (!in_array($existing->cross_sell_product_id, $submittedCrossSellIds)) {
                $existing->delete();
            }
        }

        foreach ($submittedCrossSellIds as $crossSellProductId) {
            $crossSell = ProductCrossSell::firstOrNew([
                'product_id'            => $product->id,
                'cross_sell_product_id' => $crossSellProductId,
            ]);

            $crossSell->save();
        }

        $submittedGroupedIds = array_filter($request->grouped_product_id ?? []);
        $existingGrouped     = ProductGrouped::where('product_id', $product->id)->get();

        foreach ($existingGrouped as $existing) {
            if (!in_array($existing->grouped_product_id, $submittedGroupedIds)) {
                $existing->delete();
            }
        }

        foreach ($submittedGroupedIds as $groupedProductId) {
            ProductGrouped::firstOrCreate([
                'product_id'         => $product->id,
                'grouped_product_id' => $groupedProductId,
            ]);
        }

        $product->up_sell_quantity    = $request->up_sell_quantity;
        $product->cross_sell_quantity = $request->cross_sell_quantity;
        $product->save();
    }
}
