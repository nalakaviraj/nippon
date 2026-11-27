<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $pageTitle = 'Wishlist';

        $wishlists    = getWishlists()->paginate(getPaginate());
        $cartProducts = app('ecommerce.engine')->cartManager->getProducts()->pluck('id')->toArray();

        return view('Template::wishlist', compact('pageTitle', 'wishlists', 'cartProducts'));
    }

    public function add($productId)
    {
        $product = Product::active()->where('id', $productId)->exists();

        if (!$product) {
            return responseError('not_found', [['Product not found']]);
        }

        $sessionId = session()->getId();
        $userId    = auth()->id() ?? 0;
        $wishlist  = Wishlist::where('product_id', $productId);
        $userId ? $wishlist->where('user_id', $userId) : $wishlist->where('session_id', $sessionId);
        $wishlist = $wishlist->first();

        if ($wishlist) {
            $wishlist->delete();
            $remark  = 'removed';
            $message = 'Removed from wishlist';
        } else {
            $wishlist             = new Wishlist();
            $wishlist->user_id    = $userId;
            $wishlist->session_id = $sessionId;
            $wishlist->product_id = $productId;
            $wishlist->save();
            $remark  = 'added';
            $message = 'Added to wishlist';
        }

        $wishlist = Wishlist::query();
        $userId ? $wishlist->where('user_id', $userId) : $wishlist->where('session_id', $sessionId);
        $wishlistCount = $wishlist->count();

        $html = '';

        if ($wishlistCount == 0) {
            $html = view('components.wishlist.basic.item.empty')->render();
        }

        return responseSuccess($remark, $message, ['wishlist_count' => $wishlistCount, 'html' => $html]);
    }

    public function removeWishlist(Request $request)
    {
        try {
            $productId = $request->id;

            $sessionId = session()->getId();
            $userId    = auth()->id() ?? 0;
            $wishlist  = Wishlist::where('product_id', $productId);

            $userId ? $wishlist->where('user_id', $userId) : $wishlist->where('session_id', $sessionId);
            $wishlist = $wishlist->delete();

            $wishlistCount = Wishlist::query();
            $userId ? $wishlistCount->where('user_id', $userId) : $wishlistCount->where('session_id', $sessionId);
            $wishlistCount = $wishlistCount->count();

            $html = '';

            if ($wishlistCount == 0) {
                $html = view('components.wishlist.basic.item.empty')->render();
            }

            return responseSuccess('wishlist_removed', [['Product removed from Wishlist successfully']], ['wishlist_count' => $wishlistCount, 'html' => $html]);

        } catch (\Exception $e) {
            return responseError('cart_error', [$e->getMessage()]);
        }
    }
}
