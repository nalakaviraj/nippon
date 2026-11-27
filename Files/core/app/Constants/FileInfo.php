<?php

namespace App\Constants;

class FileInfo
{

    /*
    |--------------------------------------------------------------------------
    | File Information
    |--------------------------------------------------------------------------
    |
    | This class basically contain the path of files and size 1 images.
    | All information are stored as an array. Developer will be able to access
    | this info as method and property using FileManager class.
    |
    */

    public function fileInfo()
    {
        $data['verify'] = [
            'path'      => 'assets/verify'
        ];
        $data['default'] = [
            'path'      => 'assets/images/default.png',
        ];
        $data['ticket'] = [
            'path'      => 'assets/support',
        ];
        $data['logoIcon'] = [
            'path'      => 'assets/images/logo_icon',
        ];
        $data['favicon'] = [
            'size'      => '128x128',
        ];
        $data['extensions'] = [
            'path'      => 'assets/images/extensions',
            'size'      => '36x36',
        ];
        $data['seo'] = [
            'path'      => 'assets/images/seo',
            'size'      => '1180x600',
        ];
        $data['userProfile'] = [
            'path'      => 'assets/images/user/profile',
            'size'      => '350x300',
        ];

        $data['adminProfile'] = [
            'path'      => 'assets/admin/images/profile',
            'size'      => '400x400',
        ];
        $data['push'] = [
            'path'      => 'assets/images/push_notification',
        ];
        $data['maintenance'] = [
            'path'      => 'assets/images/maintenance',
            'size'      => '660x325',
        ];
        $data['language'] = [
            'path' => 'assets/images/language',
            'size' => '50x50'
        ];
        $data['gateway'] = [
            'path' => 'assets/images/gateway',
            'size' => ''
        ];

        $data['pushConfig'] = [
            'path'      => 'assets/admin',
        ];

        $data['attributeValue'] = [
            'path'      => 'assets/images/attribute_value',
            'size'      => '50x50',
        ];

        $data['downloadableProduct'] = [
            'path' => 'assets/products/downloadable_product',
            'size' => ''
        ];

        $data['product'] = [
            'path'  => 'assets/images/product',
            'size'  => '700x700'
        ];

        $data['category'] = [
            'path' => 'assets/images/category',
            'size' => '250x375',
        ];

        $data['categoryThumb'] = [
            'path' => 'assets/images/category/thumb',
            'size' => '80x80',
        ];

        $data['brand'] = [
            'path' => 'assets/images/brand',
            'size' => '100x100',
        ];

        $data['productAttribute'] = [
            'path' => 'assets/images/product_attribute',
            'size' => '50x50'
        ];

        $data['offerBanner'] = [
            'path'  => 'assets/images/offer_banner'
        ];

        $data['campaignBanner'] = [
            'path' => 'assets/images/campaign_banner',
            'size' => '1200x400',
        ];

        $data['reviewImage'] = [
            'path' => 'assets/images/product_reviews',
            'size' => '1020x720'
        ];

        $data['bannerVideo'] = [
            'path' => 'assets/video/banner',
            'size' => '1020x720'
        ];

        return $data;
    }
}
