<?php

namespace App\Ecommerce\Product\FormSegments\Variation\VariationSegment;

use App\Constants\Status;
use App\Ecommerce\Product\FormSegments\Forms\Input;
use App\Ecommerce\Product\FormSegments\Forms\Select;
use App\Ecommerce\Product\FormSegments\Forms\Toggle;
use App\Ecommerce\Product\FormSegments\Inventory\FormGroup\BasicField;
use App\Ecommerce\Product\Product;
use App\Models\StockUnit;

class InventorySegment
{
    public $title = 'Inventory';
    public $view = 'admin.product.form.variation.inventory';

    public function segmentFields($attribute_values = null)
    {
        $productDetails = Product::$details;

        $stockUnits = StockUnit::where('status', Status::ENABLE)->get();

        $theVariant = null;

        if($productDetails) {
            $theVariant = $productDetails->variations->where('attribute_values', $attribute_values)->first();
        }

        return [
            (new Input())
                ->name('sku[]')
                ->type('text')
                ->label('SKU')
                ->validation(['nullable'])
                ->value($theVariant?->sku),

            (new Input())
                ->name('gtin[]')
                ->type('text')
                ->label('GTIN')
                ->info('Enter the GTIN (Global Trade Item Number) - a unique identifier like UPC (North America), EAN (Europe), JAN (Japan) or ISBN (books)')
                ->validation(['nullable'])
                ->value($theVariant?->gtin),

            (new Select())
                ->name('inventory_type[]')
                ->type(null)
                ->label('Inventory Type')
                ->validation(['required', 'in:0,1'])
                ->options([
                    Status::DONT_TRACK_INVENTORY => 'Don\'t Track',
                    Status::TRACK_INVENTORY => 'Track Inventory',
                ])
                ->value($theVariant?->inventory_type),

            (new Input())
                ->name('stock_quantity[]')
                ->type('number')
                ->label('Stock Quantity')
                ->validation(['required_if:inventory_type,1', 'min:0'])
                ->dependsOn('inventory_type[]|change:1')
                ->value($theVariant?->stock_quantity),

            (new Select())
                ->name('stock_unit_id[]')
                ->type(null)
                ->label('Stock Unit')
                ->validation(['required_if:inventory_type,1', 'in:' . $stockUnits->pluck('id')->implode(',')])
                ->options($stockUnits->pluck('name', 'id'))
                ->dependsOn('inventory_type[]|change:1')
                ->value($theVariant?->stock_unit_id),

            (new Toggle())
                ->name('display_available[]')
                ->type(null)
                ->label('Display Available')
                ->validation(['required_if:inventory_type,1'])
                ->dependsOn('inventory_type[]|change:1')
                ->value($theVariant?->display_available),

            (new Toggle())
                ->name('display_stock_quantity[]')
                ->type(null)
                ->label('Display Stock Quantity')
                ->validation(['required_if:display_available,on'])
                ->dependsOn(['inventory_type[]|change:1', 'display_available[]|change:1'])
                ->value($theVariant?->display_stock_quantity),

            (new Input())
                ->name('min_stock_quantity[]')
                ->type('number')
                ->label('Minimum Stock Quantity')
                ->validation(['required_if:inventory_type,1', 'min:0'])
                ->info('When tracking inventory, various actions can be triggered once stock drops to or below this minimum quantity.')
                ->dependsOn('inventory_type[]|change:1')
                ->value($theVariant?->min_stock_quantity),

            (new Select())
                ->name('low_stock_activity[]')
                ->type(null)
                ->label('Low Stock Activity')
                ->validation(['required_if:inventory_type,1', 'in:0,1,2'])
                ->info('If you track inventory, you can perform a number of different actions when the current stock quantity falls below (reaches) your minimum stock quantity.')
                ->dependsOn('inventory_type[]|change:1')
                ->options([
                    Status::LOW_STOCK_NOTHING => 'Nothing',
                    Status::LOW_STOCK_DISABLE_BUY_BUTTON => 'Disable Buy Button',
                ])
                ->value($theVariant?->low_stock_activity),

            (new Select())
                ->name('allow_backorder[]')
                ->type(null)
                ->label('Allow Backorder')
                ->validation(['required', 'in:0,1,2'])
                ->options([
                    0 => 'No',
                    1 => 'Yes',
                ])
                ->dependsOn('inventory_type[]|change:1')
                ->info('Can a user place an order if the product is out of stock?')
                ->value($theVariant?->allow_backorder ?? 0),

          

            (new Input())
                ->name('min_cart_quantity[]')
                ->type('number')
                ->label('Minimum Cart Quantity')
                ->validation(['required', 'min:1'])
                ->info('Users must add at least this quantity of the product to the cart.')
                ->value($theVariant?->min_cart_quantity ?? null),

            (new Input())
                ->name('max_cart_quantity[]')
                ->type('number')
                ->label('Maximum Cart Quantity')
                ->validation(['required', 'min:1'])
                ->info('Users can add up to this quantity of the product to the cart.')
                ->value($theVariant?->max_cart_quantity ?? null),
        ];
    }
}
