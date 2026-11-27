<?php

namespace App\Ecommerce;

use App\Ecommerce\Cart\CartManager;
use App\Ecommerce\Marketing\Coupon\CouponManager;
use App\Ecommerce\Marketing\Offer\OfferManager;
use App\Ecommerce\Order\OrderManager;
use App\Ecommerce\Product\ExternalProduct;
use App\Ecommerce\Product\GroupedProduct;
use App\Ecommerce\Product\Product;
use App\Ecommerce\Product\SimpleProduct;
use App\Ecommerce\Product\Store\StoreProduct;
use App\Ecommerce\Product\VariableProduct;
use App\Models\Category;

class Engine
{
    public $cartManager = null;

    public $orderManger = null;
    public $couponManager = null;
    public $offerManager = null;

    public $productTypes = [];
    public $type;

    public function __construct($product = null)
    {
        Product::$details = $product;
        $this->productTypes = [
            'simple'   => new SimpleProduct(),
            'variable' => new VariableProduct(),
            'grouped' => new GroupedProduct(),
        ];

        view()->composer('admin.product.form.global_config.category_selector', function ($view) {
            $view->with([
                'categories' => Category::active()->isParent()->with('allSubcategories')->get()
            ]);
        });

        $this->cartManager   = new CartManager();
        $this->couponManager = new CouponManager();
        $this->orderManger   = new OrderManager();
    }

    public function generateCreateForm($product = null)
    {
        $productType  = $this->productTypes[$this->type];
        $segmentFiles = 'admin.product.form.segment';
        return [
            'segments' => [
                'view'      => $segmentFiles,
                'variables' => ['segments' => $productType->getSegments(), 'globalConfigs' => $productType->globalConfig],
            ],
        ];
    }

    public function storeProduct($id = null)
    {
        $storeProduct       = new StoreProduct;
        $storeProduct->type = $this->productTypes[$this->type];
        $storeProduct->store($id);
        return $storeProduct;
    }
}
