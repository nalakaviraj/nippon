<?php

namespace App\Ecommerce\Product\Store;

use App\Models\ProductMedia;

class MediaStore extends StoreManager {
    private function productMediaQuery($productId) {
        return ProductMedia::where('product_id', $productId)
            ->where(function ($query) {
                $query->where('variation_id', 0)->orWhereNull('variation_id');
            });
    }

    private function removeOldVariantImages($request, $variations = []) {
        $keptVarVariants = $request->input('kept_var_variants', []);

        foreach ($variations as $variation) {
            $keptImages = $keptVarVariants[$variation->id] ?? [];

            $variation->media()
                ->whereNotIn('path', $keptImages)
                ->each(function ($media) {
                    fileManager()->removeFile(getFilePath('product') . '/' . $media->path);
                    $media->delete();
                });
        }
    }

    public function getData($request, $product) {
        $product->load('variations');
        $variations = $product->variations;

        $keptImages = $request->input('kept_var_images', []);

        $productKeptImages = collect($keptImages)->filter(function ($theValue) {
            return !is_array($theValue);
        })->values()->toArray();

        $this->productMediaQuery($product->id)
            ->whereNotIn('path', $productKeptImages)
            ->whereNull('video_link')
            ->each(function ($media) {
                fileManager()->removeFile(getFilePath('product') . '/' . $media->path);
                $media->delete();
            });

        if ($product->isVariable()) {
            $this->removeOldVariantImages($request, $variations);
        }


        if ($request->video_link) {
            $productMediaVideo = $this->productMediaQuery($product->id)->whereNotNull('video_link')->first();

            if (!$productMediaVideo) {
                $productMediaVideo = new ProductMedia();
            }

            $productMediaVideo->video_link = $request->video_link;
            $productMediaVideo->product_id = $product->id;
            $productMediaVideo->variation_id = 0;
            $productMediaVideo->for_variant = 0;
            $productMediaVideo->is_main = 0;
            $productMediaVideo->save();
        }


        foreach ($variations as $index => $variation) {

            $variationSingleFiles = $request->variants_single[$index] ?? null;
            if ($variationSingleFiles) {
                foreach ($variationSingleFiles as $variationFile) {
                    $path = fileUploader(
                        $variationFile,
                        getFilePath('product'),
                        getFileSize('product')
                    );

                    if ($variation->id) {
                        ProductMedia::where('product_id', $product->id)->where('variation_id', $variation->id)->where('is_main', 1)->delete();
                    }

                    $productMedia = new ProductMedia();
                    $productMedia->product_id = $product->id;
                    $productMedia->path = $path;
                    $productMedia->variation_id = $variation->id;
                    $productMedia->for_variant = 1;
                    $productMedia->is_main = 1;
                    $productMedia->save();
                }
            }

            // upload variations multiple
            $variationMultipleFiles = $request->variants_multiple[$index] ?? null;
            if ($variationMultipleFiles) {
                foreach ($variationMultipleFiles as $variationFile) {
                    $path = fileUploader(
                        $variationFile,
                        getFilePath('product'),
                        getFileSize('product')
                    );

                    $productMedia = new ProductMedia();
                    $productMedia->product_id = $product->id;
                    $productMedia->path = $path;
                    $productMedia->variation_id = $variation->id;
                    $productMedia->for_variant = 1;
                    $productMedia->is_main = 0;
                    $productMedia->save();
                }
            }

            $links = $request->video_links[$index] ?? null;
            if (!$links) {
                continue;
            }

            foreach ($links as $theLink) {
                $productMediaVideo = $variation->media()->videoLink()->first();

                if (!$productMediaVideo) {
                    $productMediaVideo = new ProductMedia();
                }

                $link = $links[0] ?? null;

                if ($link) {
                    $productMediaVideo->video_link = $link;
                    $productMediaVideo->product_id = $product->id;
                    $productMediaVideo->is_main = 0;
                    $productMediaVideo->variation_id = $variation->id;
                    $productMediaVideo->for_variant = 1;
                    $productMediaVideo->save();
                }
            }
        }

        if ($request->hasFile('single_upload')) {
            try {
                $mainImagePath = fileUploader(
                    is_array($request->file('single_upload')) ? $request->file('single_upload')[0] : $request->file('single_upload'),
                    getFilePath('product'),
                    getFileSize('product')
                );

                $productMedia = new ProductMedia();
                $productMedia->product_id = $product->id;
                $productMedia->path = $mainImagePath;
                $productMedia->variation_id = 0;
                $productMedia->for_variant = 0;
                $productMedia->is_main = 1;
                $productMedia->save();
            } catch (\Exception $e) {
                // Log::error('Main image upload failed: ' . $e->getMessage());
            }
        }


        foreach ($request->file('multiple_upload') ?? [] as $galleryFile) {
            try {
                $path = fileUploader(
                    $galleryFile,
                    getFilePath('product'),
                    getFileSize('product')
                );

                $productMedia = new ProductMedia();
                $productMedia->product_id = $product->id;
                $productMedia->path = $path;
                $productMedia->variation_id = 0;
                $productMedia->for_variant = 0;
                $productMedia->is_main = 0;
                $productMedia->save();
            } catch (\Exception $e) {
                // Log::error('Gallery image upload failed: ' . $e->getMessage());
            }
        }
    }
}
