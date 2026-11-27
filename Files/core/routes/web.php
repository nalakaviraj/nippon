<?php

use Illuminate\Support\Facades\Route;

// Cache clearing is available only through the authenticated admin interface.


// User Support Ticket
Route::controller('TicketController')->prefix('ticket')->name('ticket.')->group(function () {
    Route::get('/', 'supportTicket')->name('index');
    Route::get('new', 'openSupportTicket')->name('open');
    Route::post('create', 'storeSupportTicket')->name('store');
    Route::get('view/{ticket}', 'viewTicket')->name('view');
    Route::post('reply/{id}', 'replyTicket')->name('reply');
    Route::post('close/{id}', 'closeTicket')->name('close');
    Route::get('download/{attachment_id}', 'ticketDownload')->name('download');
});

Route::get('app/deposit/confirm/{hash}', 'Gateway\PaymentController@appDepositConfirm')->name('deposit.app.confirm');

Route::controller('CheckoutController')->middleware('auth')->group(function () {
    Route::get('checkout', 'checkout')->name('checkout');
    Route::post('checkout/store', 'storeCheckout')->name('checkout.store');
    Route::get('checkout/payment', 'checkoutPayment')->name('checkout.payment');
    Route::post('checkout/payment/insert', 'checkoutPaymentInsert')->name('checkout.payment.insert');
});

Route::controller('CartController')->prefix('shopping-cart')->group(function () {
    Route::get('/', 'cart')->name('shopping_cart');
    Route::post('/add/{slug}', 'addToCart')->name('product.to_cart');
    Route::post('/update-cart', 'updateCart')->name('product.update_cart');
    Route::post('/remove', 'removeCart')->name('product.remove_cart');
    Route::get('/shipping-rates/{zone}', 'shippingRates')->name('cart.shipping_rates');
    Route::get('/show-single-cart/{product_id?}/{variation_id?}', 'showSingleCart')->name('cart.show.single');
});

Route::controller('WishlistController')->prefix('wishlist')->name('wishlist.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/add/{id}', 'add')->name('add');
    Route::post('/remove', 'removeWishlist')->name('remove');
});

Route::controller('CouponController')->prefix('coupon')->group(function () {
    Route::post('/apply', 'applyCoupon')->name('apply_coupon');
    Route::post('/remove', 'removeCoupon')->name('remove_coupon');
});

Route::controller('ProductController')->prefix('products')->group(function () {
    Route::get('/', 'products')->name('products');
    Route::get('/categories/{slug?}', 'categories')->name('categories');
    Route::get('brands/{slug?}', 'brands')->name('brands');
    Route::get('/offers/{id}', 'offers')->name('offers');

    Route::get('/quick-view/{slug}', 'quickView')->name('product.quick_view');
    Route::get('product/{slug}', 'productDetails')->name('product.details');

    Route::get('load-review/{id}', 'loadProductReview')->name('product.load.review');
    Route::post('ai-review-summary', 'aiReviewSummary')->name('product.ai.review.summary');
    Route::post('ai-chat', 'aiChat')->name('product.ai.chat');
});

Route::controller('SiteController')->group(function () {
    Route::get('blogs', 'blogs')->name('blogs');
    Route::get('blog/{slug}', 'blogDetails')->name('blog.details');

    Route::post('/subscribe', 'subscribe')->name('subscribe');

    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit');
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');

    Route::post('subscribe', 'subscribe')->name('subscribe');

    Route::get('all-category', 'allCategory')->name('all.category');
    Route::get('all-deals', 'allDeals')->name('all.deals');

    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');

    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');

    Route::get('policy/{slug}', 'policyPages')->name('policy.pages');

    Route::get('placeholder-image/{size}', 'placeholderImage')->withoutMiddleware('maintenance')->name('placeholder.image');
    Route::get('maintenance-mode', 'maintenance')->withoutMiddleware('maintenance')->name('maintenance');

    Route::get('order-confirmation/{orderNumber}', 'orderConfirmation')->name('order.confirmation');
    Route::get('order-details/{orderNumber}', 'orderDetails')->name('order.details');
    Route::get('track-order/{orderNumber?}', 'trackOrder')->name('order.track');
    Route::get('/print/{orderNumber}', 'print')->name('order.print');

    Route::get('/{slug}', 'pages')->name('pages');
    Route::get('/', 'index')->name('home');
});

// Payment
Route::prefix('deposit')->name('deposit.')->controller('Gateway\PaymentController')->group(function () {
    Route::get('confirm', 'depositConfirm')->name('confirm');
    Route::get('manual', 'manualDepositConfirm')->name('manual.confirm');
    Route::post('manual', 'manualDepositUpdate')->name('manual.update');
});
