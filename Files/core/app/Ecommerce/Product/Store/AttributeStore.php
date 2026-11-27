<?php

namespace App\Ecommerce\Product\Store;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\ProductAttribute;

class AttributeStore extends StoreManager
{
    public function getData($request, $product)
    {



        $attributes = $request->attribute_name;
        array_pop($attributes);
        foreach ($attributes as $key => $attributeName) {
            if ($request->attribute_id[$key]) {
                $attribute = Attribute::find($request->attribute_id[$key]);
            } else {
                $attribute = new Attribute();
            }

            $attribute->name = $attributeName;
            $attribute->control_type = $request->attribute_control_type[$key];
            $attribute->is_global = isset($request->attribute_save_globally[$key]) ? 1 : 0;
            $attribute->save();

            foreach (($request->attribute_value_name[$key] ?? []) as $valueKey => $valueName) {
                if (!$valueName) continue;

                if (isset($request->attribute_value_id[$key][$valueKey]) && $request->attribute_value_id[$key][$valueKey] != null) {
                    $attributeValue = AttributeValue::findOrFail($request->attribute_value_id[$key][$valueKey]);
                } else {
                    $attributeValue = new AttributeValue();
                }
                $attributeValue->products()->detach($product->id);
                $attributeValue->attribute_id = $attribute->id;
                $attributeValue->name = $valueName;
                if ($attribute->control_type == 'color' || $attribute->control_type == 'color_text') {
                    $attributeValue->color_code = $request->attribute_value_color[$key][$valueKey];
                }
                if ($attribute->control_type == 'image' || $attribute->control_type == 'image_text') {
                    $attributeImage = $attributeValue->image;
                    if (isset($request->attribute_value_image[$key][$valueKey]) && $request->attribute_value_image[$key][$valueKey] != null) {
                        $attributeImage = fileUploader($request->attribute_value_image[$key][$valueKey], getFilePath('productAttribute'), getFileSize('productAttribute'), $attributeValue->image);
                    }
                    $attributeValue->image = $attributeImage;
                }
                $attributeValue->is_pre_selected = $request->attribute_value_pre_selected[$key][$valueKey];
                $attributeValue->save();
                $attributeValue->products()->attach($product->id);
            }

            if (isset($request->attribute_value_id[$key]) && $request->attribute_value_id[$key] && is_array($request->attribute_value_id[$key])) {

                // use array pop here for remove the last value of null
                $attributeValueIds = array_filter(
                    $request->attribute_value_id[$key],
                    fn($value) => !is_null($value)
                );
                // end the customization
                $shouldRemoveValues = $attribute->values()->whereNotIn('id', $attributeValueIds)->get();

                foreach ($shouldRemoveValues as $oldValue) {
                    $oldValue->products()->detach($product->id);
                    fileManager()->removeFile(getFilePath('productAttribute') . '/' . $oldValue->image);
                    $oldValue->delete();
                }
            }

            ProductAttribute::where('product_id', $product->id)->where('attribute_id', $attribute->id)->delete();

            $productAttribute = new ProductAttribute();
            $productAttribute->product_id = $product->id;
            $productAttribute->attribute_id = $attribute->id;
            $productAttribute->is_visible = isset($request->attribute_is_visible[$key]) ? 1 : 0;
            $productAttribute->save();
        }
        $attributeId = $request->attribute_id;
        array_pop($attributeId);
        $shouldRemoveAttributes = $product->attributes()->whereNotIn('attributes.id', isset($attributeId) ? $attributeId : [])->get();
        foreach ($shouldRemoveAttributes as $key => $shouldRemoveAttribute) {
            ProductAttribute::where('product_id', $product->id)->where('attribute_id', $shouldRemoveAttribute->id)->delete();
            foreach ($shouldRemoveAttribute->values as $key => $attributeValue) {
                $attributeValue->products()->detach($product->id);
                if (!$shouldRemoveAttribute->is_global) {
                    fileManager()->removeFile(getFilePath('productAttribute') . '/' . $attributeValue->image);
                    $attributeValue->delete();
                }
            }
            if (!$shouldRemoveAttribute->is_global) {
                $shouldRemoveAttribute->delete();
            }
        }
    }
}
