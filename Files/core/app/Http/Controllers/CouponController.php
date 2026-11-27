<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CouponController extends Controller
{
    public function applyCoupon(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'coupon_code' => 'required'
        ]);

        if ($validation->fails()) {
            return responseError('validation_error', $validation->errors());
        }

        try {
            $couponManager = app('ecommerce.engine')->couponManager;
            $result = $couponManager->apply($request->coupon_code);
            $cartSummary = app('ecommerce.engine')->cartManager->getCartSummary();

            $notify[] = ['Coupon applied successfully'];

            $data = [
                'summary_html' => view('components.cart.'.activeTemplateName().'.summary', compact('cartSummary'))->render(),
                'data' => $result,
                'summary'=>$cartSummary
            ];

            return responseSuccess('coupon_applied', $notify, ['data' => $data]);
        } catch (\Exception $e) {
            $notify[] = [$e->getMessage()];
            return responseError('error', $notify);
        }
    }

    public function removeCoupon()
    {
        try {
            $couponManager = app('ecommerce.engine')->couponManager;
            $couponManager->removeCoupon();
            $notify[] = ['Coupon removed successfully'];

            $cartSummary = app('ecommerce.engine')->cartManager->getCartSummary();

            $data = [
                'view' => view('components.cart.'.activeTemplateName().'.summary', compact('cartSummary'))->render(),
                'summary'=>$cartSummary
            ];

            return responseSuccess('coupon_removed', $notify, $data);
        } catch (\Exception $e) {
            $notify[] = [$e->getMessage()];
            return responseError('error', $notify);
        }
    }
}
