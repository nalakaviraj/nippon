@extends("Template::layouts.$layout")

@section('content')
    <div class="{{ $layout == 'frontend' ? 'py-60 section-bg my-5' : '' }}">
        <div class="{{ $layout == 'frontend' ? 'container ' : '' }}">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
                <h5 class="dashboard-section-title mb-0">{{ __($pageTitle) }}</h5>
                <a class="btn  btn--sm btn-outline--base" target="_blank"
                    href="{{ route('order.print', shortEncrypt($order->order_number)) }}">
                    <i class="las la-print"></i>
                    @lang('Print Invoice')
                </a>
            </div>

            <div class="row gy-4 mb-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card custom--card order-details--card h-100">
                        <div class="card-header">
                            <h6 class="card-title">@lang('Order Overview')</h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group--custom">
                                <li class="list-group-item">
                                    <span class="label">@lang('Order No')</span>
                                    <span class="value">#{{ $order->order_number }}</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="label">@lang('Order Date')</span>
                                    <span class="value">{{ showDateTime($order->created_at) }}</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="label">@lang('Payment Via')</span>
                                    <span class="value">{{ $order->payment_via }}</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="label">@lang('Order Status')</span>
                                    @php echo $order->status_badge @endphp
                                </li>
                                <li class="list-group-item mb-0">
                                    <span class="label">@lang('Order Payment Status')</span>
                                    @php echo $order->payment_status_badge @endphp
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card custom--card order-details--card h-100">
                        <div class="card-header">
                            <h6 class="card-title">@lang('Order Summary')</h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group--custom">
                                <li class="list-group-item">
                                    <span class="label">@lang('Subtotal')</span>
                                    <span class="value">{{ showAmount($order->subtotal) }}</span>
                                </li>
                                @if ($order->discount > 0)
                                    <li class="list-group-item">
                                        <span class="label">(-) @lang('Discount')</span>
                                        <span class="value text--success">{{ showAmount($order->discount) }}</span>
                                    </li>
                                @endif
                                <li class="list-group-item">
                                    <span class="label">(+) @lang('Shipping')</span>
                                    <span class="value">{{ showAmount($order->shipping_charge) }}</span>
                                </li>
                                <li class="list-group-item total">
                                    <span class="label">@lang('Total')</span>
                                    <span class="value">{{ showAmount($order->total) }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-lg-4">
                    <div class="card custom--card order-details--card h-100">
                        <div class="card-header">
                            <h6 class="card-title">@lang('Shipping Information')</h6>
                        </div>
                        <div class="card-body">
                            @php
                                $shippingAddress = $order->shipping_address;
                            @endphp
                            <ul class="list-group list-group--custom">
                                <li class="list-group-item">
                                    <span class="label">@lang('Name')</span>
                                    <span
                                        class="value">{{ ($shippingAddress->firstname ?? '') . ' ' . ($shippingAddress->lastname ?? '') }}</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="label">@lang('Address')</span>
                                    <span class="value">{{ $shippingAddress->address ?? '' }}</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="label">@lang('State')</span>
                                    <span class="value">{{ $shippingAddress->state ?? '' }}</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="label">@lang('City')</span>
                                    <span class="value">{{ $shippingAddress->city ?? '' }}</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="label">@lang('Zip')</span>
                                    <span class="value">{{ $shippingAddress->zip ?? '' }}</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="label">@lang('Country')</span>
                                    <span class="value">{{ $shippingAddress->country ?? '' }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="data-table">
                <div class="data-table__body">
                    <div class="table--responsive">
                        <table class="table table--custom table--responsive-lg">
                            <thead>
                                <tr>
                                    <th>@lang('Item')</th>
                                    <th>@lang('Price')</th>
                                    <th>@lang('Quantity')</th>
                                    <th>@lang('Total Price')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->orderItems as $orderItem)
                                    <tr>
                                        <td>
                                            <div class="order-item">
                                                <img class="order-item__thumb"
                                                    src="{{ getImageSrc('product', $orderItem->product->main_image ?? '') }}"
                                                    alt="@lang('Image')" />
                                                <div class="order-item__content">
                                                    <h6 class="order-item__title">
                                                        {{ $orderItem->product->name }}
                                                    </h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ showAmount($orderItem->price) }}</td>
                                        <td>{{ $orderItem->quantity }}</td>
                                        <td>{{ showAmount($orderItem->subtotal) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .table.order-table thead th {
            color: hsl(var(--black));
            font-size: 1rem;
        }

        .table.order-table tbody td {
            color: hsl(var(--black));
            font-size: 1rem;
            font-weight: 500;
        }

        .order-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media screen and (max-width: 991px) {
            .order-item {
                flex-direction: row-reverse;
            }
        }

        .order-item__thumb {
            width: 40px;
            display: block;
            object-fit: cover;
            border-radius: 4px;
            flex-shrink: 0;
        }

        @media screen and (max-width: 991px) {
            .order-item__thumb {
                width: 32px;
            }
        }

        .order-item__content {
            flex-grow: 1;
        }

        .order-item__title {
            margin-bottom: 0px;
        }

        @media screen and (max-width: 1399px) {
            .order-item__title {
                font-size: 0.875rem;
            }
        }

        @media screen and (max-width: 991px) {
            .order-item__title {
                text-align: right;
            }
        }

        .order-details--card {
            border: 1px solid hsl(var(--border-color));
            box-shadow: none;
        }

        .order-details--card .card-title {
            margin-bottom: 0px;
        }

        .order-details--card .card-header {
            padding: 12px 16px;
            background-color: hsl(var(--base));
        }

        .order-details--card .card-header .card-title {
            color: hsl(var(--white));
        }

        .order-details--card .card-body {
            padding: 16px;
        }

        .order-details--card .card-footer {
            padding: 8px 16px;
        }

        .list-group-item {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 5px;
        }

        .custom--card {
            overflow: hidden;
        }

        @media screen and (max-width: 575px) {
            .custom--card {
                padding: 0px;
            }
        }

        .table thead tr th:nth-child(2) {
            text-align: center;
        }
    </style>
@endpush
