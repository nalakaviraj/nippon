@extends('Template::layouts.frontend')
@section('content')
    <section class="dashboard my-120 cart">
        <div class="container large-container">
            <div class="cart-header">
                <h5 class="cart-header__title">
                    @lang('Shopping Cart') <i class="las la-shopping-cart"></i>
                </h5>
                <p class="desc mb-0"><span class="cartItemsCount">{{ getCartItemsCount() }}</span> @lang('Items in cart')</p>
            </div>
            <x-cart.basic.carts :cartManager=$cartManager />
        </div>
    </section>
@endsection

@push('style')
    <style>
        .product-item__delete-btn.action-button {
            padding: 0px !important;
            border: none !important;
            font-size: 1rem !important;
        }

        .product-item__delete-btn.action-button.active {
            border: none !important;
            background-color: transparent !important;
        }

        .favorite:hover {
            color: hsl(var(--base));
        }

        .favorite.active {
            color: hsl(var(--base));
        }

        /* Cart quantity styling to match product details qty design */
        .cart .qnty-cart-list {
            justify-content: flex-start;
        }

        .cart .qnty-cart-list .product-qty {
            gap: 0;
        }

        .cart .qnty-cart-list .product-qty__btn {
            width: 24px;
            height: 24px;
            padding: 0;
            background: #fff !important;
            font-size: 12px;
            color: hsl(var(--black));
            border: 1px solid hsl(var(--border-color));
        }

        .cart .qnty-cart-list .product-qty__btn.minus-btn,
        .cart .qnty-cart-list .product-qty__btn.productQtyDecrement {
            border-right: 1px solid #E5E5E5;
        }

        .cart .qnty-cart-list .product-qty__btn.plus-btn,
        .cart .qnty-cart-list .product-qty__btn.productQtyIncrement {
            border-left: 1px solid #E5E5E5;
        }

        .cart .qnty-cart-list .product-qty__btn:hover,
        .cart .qnty-cart-list .product-qty__btn:focus {
            color: hsl(var(--white)) !important;
            border-color: hsl(var(--base)) !important;
            background-color: hsl(var(--base)) !important;
        }

        .cart .qnty-cart-list input.quantity-spinner {
            line-height: 46px;
            height: 24px;
            width: 60px !important;
            padding: 0 !important;
            border: none;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            color: #101010;
            background: transparent;
        }


        .cart-list-item__thumb img {
            height: 100px;
        }
    </style>
@endpush
