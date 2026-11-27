@extends('Template::layouts.frontend')
@section('content')
    <section class="wishlist my-120">
        <div class="container">
            <x-wishlist.basic.wishlists :wishlists=$wishlists :cartProducts=$cartProducts />
        </div>
    </section>
@endsection

@push('style')
    <style>
        .product-item__delete-btn.action-button {
            --size: 28px;
            width: var(--size);
            height: var(--size);
            border-radius: 50% !important;
            position: absolute !important;
            top: 20px;
            right: 20px;
            z-index: 9 !important;
            font-size: calc(var(--size) * 0.4) !important;
            color: hsl(var(--danger)) !important;
            border: 1px solid hsl(var(--danger)) !important;
            background-color: hsl(var(--danger) / 0.2) !important;
            padding: 0 !important;
            line-height: 100% !important;
            transition: 0.3s e ase !important;
        }
        .cart-btn i {
            margin-left: 5px;
            font-size: 14px;
        }

        .product-item__delete-btn.action-button i {
            color: inherit !important;
        }

        @media screen and (max-width: 575px) {
            .product-item__delete-btn.action-button {
                --size: 24px;
                top: 16px;
                right: 16px;
            }
        }

        .product-item__delete-btn.action-button:hover,
        .product-item__delete-btn.action-button:focus {
            outline: none;
            box-shadow: none;
            color: hsl(var(--white)) !important;
            background-color: hsl(var(--danger)) !important;
        }

        .wishListCard .product-price .label {
            color: hsl(var(--black))
        }

        .wishListCard .product-price {
            color: hsl(var(--base));
        }

        .wishlist-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .wishlist-empty__title {
            color: hsl(var(--black)/0.7);
            margin-bottom: 6px;
        }

        .wishlist-empty__desc {
            font-size: 0.875rem;
            color: hsl(var(--black)/0.5);
        }

        .wishlist-empty__desc i {
            color: hsl(var(--base));
        }

        .wishlist-empty svg {
            animation: pulse 1.8s infinite ease-in-out;
        }

        @media screen and (max-width: 575px) {
            .wishlist-empty svg {
                width: 64px;
                height: 64px;
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.7;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
@endpush
