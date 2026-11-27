<?php

namespace App\Http\Controllers\User;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductReview;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function reviewProduct(Request $request) {
        $request->validate([
            'images'     => ['nullable', 'array', 'max:3'],
            'images.*'   => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'rating'     => 'required|integer|min:1|max:5',
            'review'     => 'required|string|max:1000',
            'product_id' => 'required|exists:products,id',
        ]);

        $cantUpdateReview = false;
        $existing         = false;

        $canReview = Product::whereHas('orderItems.order', function ($q) {
            $q->where('user_id', auth()->id())->delivered();
        })->find($request->product_id);

        if (!$canReview) {
            $notify[] = ['error', 'You can\'t review the porduct'];
            return back()->withNotify($notify);
        }

        $review = ProductReview::where('product_id', $request->product_id)
            ->where('user_id', auth()->id())
            ->first();

        if ($review) {
            $existing = true;
        }

        if ($review && $cantUpdateReview) {
            $notify[] = ['error', 'You have already reviewed this product.'];
            return back()->withNotify($notify);
        }

        if (!$review) {
            $review = new ProductReview();
        }

        $review->product_id = $request->product_id;
        $review->user_id    = auth()->id();
        $review->rating     = $request->rating;
        $review->review     = $request->review;
        $review->status     = Status::REVIEW_PENDING;
        $review->save();


        if ($request->has('images') || $request->has('existing_images')) {
            $keptImages = $request->input('existing_images', []);
            $keptImages = is_array($keptImages) ? array_values(array_filter($keptImages)) : [];

            if ($existing) {
                $currentImages = is_array($review->images) ? $review->images : [];
                $removedImages = array_diff($currentImages, $keptImages);
                foreach ($removedImages as $imgSrc) {
                    fileManager()->removeFile(getFilePath('reviewImage') . '/' . $imgSrc);
                }
            }

            $newImages = $request->file('images', []);
            if (!is_array($newImages)) {
                $newImages = [$newImages];
            }

            $maxImages = 3;
            if (count($keptImages) + count($newImages) > $maxImages) {
                $notify[] = ['error', 'You can upload max 3 image'];
                return back()->withNotify($notify);
            }

            $imageSrcArr = $keptImages;

            foreach ($newImages as $imageFile) {
                if (!$imageFile) {
                    continue;
                }
                $imageSrcArr[] = fileUploader(
                    $imageFile,
                    getFilePath('reviewImage'),
                    getFileSize('reviewImage')
                );
            }

            $review->images = $imageSrcArr;
            $review->save();
        }

        $notify[] = ['success', 'Thank you for your review'];
        return back()->withNotify($notify);
    }

    public function reviewProducts() {
        $pageTitle = 'Products for Review';
        $products = Product::whereHas('orderItems.order', function ($q) {
            $q->where('user_id', auth()->id())->delivered();
        })
            ->with([
                'orderItems' => function ($q) {
                    $q->whereHas('order', function ($q2) {
                        $q2->where('user_id', auth()->id());
                    });
                },
                'review',
            ])
            ->distinct()
            ->paginate(getPaginate());

        return view('Template::user.product.review_products', compact('products', 'pageTitle'));
    }
}
