<?php

namespace App\Ecommerce\Product\Traits;

use Illuminate\Support\Str;

trait SegmentMeta
{
    public function getIcon()
    {
        $theIconView = $this->icon ?? Str::snake($this->title);

        $theView = 'admin.product.icons.segments.' . $theIconView;

        if (view()->exists($theView)) {
            return view($theView);
        } else {
            throw new \Exception(sprintf(
                "The view is not found for the segment: %s, expected view: %s",
                $this->title ?? static::class,
                $theView
            ));
        }
    }
}
