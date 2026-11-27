<?php

namespace App\Ecommerce\Product\Store;

use App\Models\ProductDownloadableFile;
use App\Models\ProductVariation;

class VariationStore extends StoreManager
{
    public function getData($request, $product)
    {
        $attributeValues = $product->load('attributes.values')->attributes->flatMap(function ($attribute) {
            return $attribute->values;
        });

        $attributeValueList = $attributeValues->pluck('id', 'name');

        $newAttributeValueSets = collect($request->variations ?? [])
            ->map(fn($variation) => json_encode($this->getAttributeValues($variation, $attributeValueList)));

        ProductVariation::where('product_id', $product->id)
            ->whereNotIn('attribute_values', $newAttributeValueSets)
            ->delete();

        foreach ($request->variations ?? [] as $key => $variation) {
            $attributes = $this->getAttributeValues($variation, $attributeValueList);
            $jsonAttributes = json_encode($attributes);

            $productVariation = ProductVariation::where('product_id',$product->id)->where('attribute_values', $jsonAttributes)->first()
                ?? new ProductVariation();

            $productVariation->product_id        = $product->id;
            $productVariation->attribute_values  = $attributes;
            $productVariation->regular_price     = $request->regular_price[$key] ?? 0;
            $productVariation->sale_price        = $request->sale_price[$key] ?? 0;
            $productVariation->sku               = $request->sku[$key] ?? null;
            $productVariation->gtin              = $request->gtin[$key] ?? null;
            $productVariation->inventory_type    = $request->inventory_type[$key] ?? 0;
            $productVariation->min_cart_quantity = $request->min_cart_quantity[$key] ?? 0;
            $productVariation->max_cart_quantity = $request->max_cart_quantity[$key] ?? 0;
            $productVariation->allow_backorder   = $request->allow_backorder[$key] ?? 0;
            $productVariation->weight            = $request->weight[$key] ?? 0;
            $productVariation->length            = $request->length[$key] ?? 0;
            $productVariation->width             = $request->width[$key] ?? 0;
            $productVariation->height            = $request->height[$key] ?? 0;
            $productVariation->shipping_class    = $request->shipping_class[$key] ?? null;
            $productVariation->stock_quantity    = $request->stock_quantity[$key] ?? 0;
            $productVariation->sale_is_scheduled     = isset($request->schedule[$key]) && $request->schedule[$key] === 'on' ? 1 : 0;
            $productVariation->schedule_sale_start   = isset($request->start_time[$key]) ? $request->start_time[$key] : null;
            $productVariation->schedule_sale_end     = isset($request->end_time[$key]) ? $request->end_time[$key] : null;
            $productVariation->stock_unit_id         = $request->stock_unit_id[$key] ?? 0;

            $productVariation->display_available     = isset($request->display_available[$key]) && $request->display_available[$key] === 'on' ? 1 : 0;
            $productVariation->display_stock_quantity     = isset($request->display_stock_quantity[$key]) && $request->display_stock_quantity[$key] === 'on' ? 1 : 0;
            $productVariation->min_stock_quantity    = $request->min_stock_quantity[$key] ?? 0;
            $productVariation->low_stock_activity    = $request->low_stock_activity[$key] ?? 0;
            $productVariation->threshold_quantity    = $request->threshold_quantity[$key] ?? 0;
            $productVariation->save();

            $this->variations[] = $productVariation;

            $files = [];

            foreach ($request->downloadable_file ?? [] as $subArray) {
                foreach ($subArray as $i => $value) {
                    $files[$i][] = $value;
                }
            }
            foreach ($files[$key] ?? [] as $file) {
                try {
                    $fileName = fileUploader($file, getFilePath('downloadableProduct'), getFileSize('downloadableProduct'));
                } catch (\Exception $exp) {
                    continue;
                }
                $downloadableFile = new ProductDownloadableFile();
                $downloadableFile->product_id = $product->id;
                $downloadableFile->product_variation_id = $productVariation->id;
                $downloadableFile->file_path = $fileName;
                $downloadableFile->save();
            }
        }
    }

    private function getAttributeValues($input, $items)
    {
        $keys = array_map('trim', explode('-', $input));
        $values = [];

        foreach ($keys as $key) {
            if (isset($items[$key])) {
                $values[] = $items[$key];
            }
        }

        sort($values);

        return $values;
    }

}
