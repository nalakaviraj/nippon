<?php

namespace App\Ecommerce\Product\FormSegments\Forms;

use App\Ecommerce\Product\Product;
use App\Ecommerce\Product\Store\MediaStore;
use App\Ecommerce\Product\Traits\SegmentMeta;

class MediaContent
{
    use SegmentMeta;

    public $title = 'Media';
    public $view = 'admin.product.form.media';
    public $productStoreManager = MediaStore::class;

    public function fields($theVariation = null)
    {
        $productDetails = Product::$details;

        $videoMedia = $productDetails?->media()?->videoLink()->first();

        return [
            (new Input())
                ->name($theVariation ? 'video_links[]' : 'video_link')
                ->type('text')
                ->label('Video Link')
                ->validation(['nullable', 'max:255'])
                ->value($videoMedia?->video_link),
        ];
    }

    public function segmentFields($attribute_values = null, $theVariant = null)
    {
        $productDetails = Product::$details;

        if ($theVariant) {
            $videoMedia = $theVariant?->media()?->videoLink()->first();
        } else {
            $videoMedia = $productDetails?->media()?->videoLink()->first();
        }

        return [
            (new Input())
                ->name($theVariant ? 'video_links[]' : 'video_link')
                ->type('text')
                ->label('Video Link')
                ->validation(['nullable', 'max:255'])
                ->value($videoMedia?->video_link),
        ];
    }

    public function render($theVariation = null)
    {
        return view($this->view, [
            'for_variation' => true,
            'variation' => $theVariation
        ]);
    }

}
