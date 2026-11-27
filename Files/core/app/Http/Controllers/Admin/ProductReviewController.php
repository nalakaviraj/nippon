<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use App\Models\ProductReviewReply;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function reviews(Request $request)
    {
        $pageTitle = "All Product Reviews";

        $reviews = ProductReview::searchable(['review', 'rating', 'product:name', 'user:username'])
            ->with(['product', 'user'])
            ->whereHas('product')
            ->whereHas('user');

        if ($request->has('is_viewed') && $request->is_viewed != null) {
            $reviews = $reviews->where('is_viewed', $request->is_viewed);
        }

        $reviews = $reviews->latest()->paginate(getPaginate());

        return view('admin.product.review.index', compact('pageTitle', 'reviews'));
    }

    public function reviewDelete($id)
    {
        $review = ProductReview::findOrFail($id);

        foreach ($review->images ?? [] as $imageSrc) {
            fileManager()->removeFile(getFilePath('reviewImage') . '/' . $imageSrc);
        }

        $reply = $review->productReviewReply;

        if ($reply) {
            foreach ($reply->images ?? [] as $imageSrc) {
                fileManager()->removeFile(getFilePath('reviewImage') . '/' . $imageSrc);
            }
            $reply->delete();
        }

        $review->delete();

        $notify[] = ['success', 'Review deleted successfully'];
        return back()->withNotify($notify);
    }

    public function view($id)
    {
        $pageTitle = 'Product Review';
        $review    = ProductReview::with(['product:id,name', 'user:id,firstname,lastname,username,image'])->findOrFail($id);

        $review->is_viewed = Status::YES;
        $review->save();
        return view('admin.product.review.view', compact('pageTitle', 'review'));
    }

    public function reviewApprove($id)
    {
        $review                = ProductReview::findOrFail($id);
        $review->status        = Status::REVIEW_APPROVED;
        $review->reject_reason = '';
        $review->save();

        notify($review->user, 'REVIEW_APPROVE', [
            'product_name' => $review->product->name,
        ]);

        $notify[] = ['success', 'Review approved successfully'];
        return back()->withNotify($notify);
    }

    public function reviewReject(Request $request, $id)
    {
        $request->validate([
            'reject_reason' => 'required|string',
        ]);

        $review                = ProductReview::with('user')->findOrFail($id);
        $review->status        = Status::REVIEW_REJECTED;
        $review->reject_reason = $request->reject_reason;
        $review->save();

        notify($review->user, 'REVIEW_REJECT', [
            'product_name'    => $review->product->name,
            'rejected_reason' => $review->reject_reason,
        ]);

        $notify[] = ['success', 'Review rejected successfully'];
        return back()->withNotify($notify);
    }

    public function reviewReply(Request $request, $id)
    {
        $request->validate([
            'comment'  => ['required', 'string', 'max:2000'],
            'images'   => ['nullable', 'array', 'max:10'],
            'images.*' => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ], [
            'comment.required' => 'Please write your reply',
        ]);

        $review = ProductReview::with(['productReviewReply'])->findOrFail($id);

        $update = false;

        if ($review->productReviewReply) {
            $reply   = $review->productReviewReply;
            $update  = true;
            $message = 'Reply updated successfully';
        } else {
            $reply   = new ProductReviewReply();
            $message = 'Replied successfully';
        }

        $reply->comment           = $request->comment;
        $reply->admin_id          = auth()->guard('admin')->id();
        $reply->product_review_id = $id;
        $reply->save();

        if ($request->has('files')) {
            if ($update) {
                foreach ($reply->images ?? [] as $imgSrc) {
                    fileManager()->removeFile(getFilePath('reviewImage') . '/' . $imgSrc);
                }
            }

            $imageSrcArr = [];

            foreach ($request->file('files') as $imageFile) {
                $imageSrcArr[] = fileUploader(
                    $imageFile,
                    getFilePath('reviewImage'),
                    getFileSize('reviewImage')
                );
            }

            $reply->images = $imageSrcArr;
            $reply->save();
        }

        $notify[] = ['success', $message];
        return back()->withNotify($notify);
    }
}
