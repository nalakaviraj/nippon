<?php

namespace App\Ecommerce\Product\FormSegments\Basic;

use App\Ecommerce\Product\FormSegments\Forms\Input;
use App\Ecommerce\Product\FormSegments\Forms\Select;
use App\Ecommerce\Product\FormSegments\Forms\Textarea;
use App\Ecommerce\Product\FormSegments\Forms\TextareaNic;
use App\Ecommerce\Product\FormSegments\Forms\Toggle;
use App\Ecommerce\Product\Product;
use App\Models\Brand;

class ProductBasic extends BasicFields {
    public function getIcon() {
        return view('admin.product.icons.segments.basic');
    }

    public function fields() {

        $productDetails = Product::$details;
        $brands = Brand::active()->get();

        $fields = [
            (new Input())->name('name')->label('Name')->type('text')->validation(['required'])->value($productDetails?->name),
            (new TextareaNic())->name('description')->label('Description')->validation(['required'])->value($productDetails?->description),
            (new Textarea())->name('short_description')->label('Short Description')->validation(['required'])->value($productDetails?->short_description),

            (new Select())
                ->name('brand_id')
                ->type(null)
                ->label('Brand')
                ->selectTwo(true)
                ->validation(['required', 'in:' . $brands->pluck('id')->implode(',')])
                ->options(['' => 'Select One'] + $brands->pluck('name', 'id')->toArray())
                ->value($productDetails?->brand_id),

            (new Toggle())
                ->name('is_featured')
                ->type(null)
                ->label('Featured')
                ->validation(['nullable'])
                ->value($productDetails?->is_featured),

            (new Toggle())
                ->name('show_deals')
                ->type(null)
                ->label('Show In Deals Section')
                ->validation(['nullable'])
                ->value($productDetails?->show_deals),

            (new Toggle())
                ->name('limited_stock')
                ->type(null)
                ->label('Limited Stock')
                ->validation(['nullable'])
                ->value($productDetails?->limited_stock),
        ];

        return $fields;
    }
}
