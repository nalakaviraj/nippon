@extends('Template::layouts.frontend')
@section('content')
    <section class="my-120">
        <div class="container">
            <div class="card custom--card order-confirmation mx-auto ">
                <div class="card-body">
                    <span class="order-confirmation-icon">
                        <img src="{{ asset(activeTemplate(true) . 'images/order-completed.gif') }}">
                    </span>
                    <h4 class="order-confirmation-title">@lang('Order Confirmed')</h4>
                    <p class="order-confirmation-desc">@lang('Your order has been placed successfully')</p>
                    <ul class="order-confirmation-list">
                        <li class="order-confirmation-list-item">
                            <span class="label">@lang('Order No')</span>
                            <span class="value">{{ $order->order_number }}</span>
                        </li>
                        @if ($order->deposit && $order->deposit->status == Status::PAYMENT_PENDING)
                            <li class="order-confirmation-list-item">
                                <span class="label">@lang('Payment Status')</span>
                                <span class="value">
                                    <span class="badge badge--warning">@lang('Pending')</span>
                                </span>
                            </li>
                        @endif
                        <li class="order-confirmation-list-item">
                            <span class="label">@lang('Subtotal')</span>
                            <span class="value">{{ showAmount($order->subtotal) }}</span>
                        </li>
                        @if ($order->discount > 0)
                            <li class="order-confirmation-list-item">
                                <span class="label">(-) @lang('Discount')</span>
                                <span class="value text--success">{{ showAmount($order->discount) }}</span>
                            </li>
                        @endif
                        <li class="order-confirmation-list-item border-0 pb-0">
                            <span class="label">(+) @lang('Shipping')</span>
                            <span class="value">{{ showAmount($order->shipping_charge) }}</span>
                        </li>
                        <li class="order-confirmation-list-item total">
                            <strong class="label">@lang('Total')</strong>
                            <strong class="value">{{ showAmount($order->total) }}</strong>
                        </li>
                    </ul>
                    <a class="btn btn--base w-100 mt-3" href="{{ route('order.details', shortEncrypt($order->order_number)) }}">
                        @lang('View Details')
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('style')
    <style>
        .order-confirmation {
            max-width: 480px;
            width: 100%;
        }

        .order-confirmation-list-item:not(:last-child) {
            border-bottom: 1px dashed hsl(var(--black) / 0.1);
            padding-bottom: 12px;
        }

        .order-details-link {
            max-width: 480px;
            width: 100%;
            margin-inline: auto;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.875rem;
            color: hsl(var(--heading-color));
        }

        .order-confirmation-title {
            text-align: center;
            margin-bottom: 12px;
        }

        .order-confirmation-desc {
            margin-bottom: 32px;
            text-align: center;
        }

        .order-confirmation-icon {
            text-align: center;
            display: block;
        }

        .order-confirmation-list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 0.875rem;
        }

        .order-confirmation-list-item:not(:last-child) {
            margin-bottom: 12px;
        }

        .order-confirmation-list-item .label {
            font-weight: 500;
        }

        .order-confirmation-list-item .value {
            color: hsl(var(--heading-color));
            font-weight: 600;
        }

        .order-confirmation-list-item.total {
            padding-top: 20px;
            border-top: 1px solid hsl(var(--border-color));
        }

        .order-confirmation-list-item strong.value,
        .order-confirmation-list-item strong.label {
            font-weight: 700;
            font-size: 1rem;
        }
    </style>
@endpush
