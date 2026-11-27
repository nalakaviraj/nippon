<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->order_number }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #222;
            margin: 0;
            padding: 0;
            background: #fff;
        }

        .invoice-container {
            max-width: 800px;
            margin: auto;
            border: 1px solid #e0e0e0;
            padding: 24px;
        }

        .header {
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .company-info {
            margin-top: 10px;
            font-size: 12px;
            color: #555;
        }

        .company-info p {
            margin: 2px 0;
        }

        .status-badges {
            margin-top: 10px;
        }

        .badge {
            display: inline-block;
            background: #f2f2f2;
            border-radius: 4px;
            font-size: 10px;
            padding: 4px 8px;
            margin-right: 5px;
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 12px;
            text-align: left;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ddd;
            vertical-align: top;
        }

        th {
            background-color: #ebebeb;
            text-align: left;
        }

        .section tr td{
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

        .order-item {
            border: 0;
        }

        .order-item td {
            border: 0;
            padding: 0;
            text-align: left !important;
        }

        .order-item .text{
            padding-left: 10px;
        }

        .order-item td:first-child {
            width: 50px;
        }

        .order-item img {
            width: 50px;
            height: 50px;
        }

        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .info-list li {
            padding: 5px 0;
            display: flex;
            justify-content: space-between;
        }

        .row {
            display: flex;
            gap: 30px;
        }

        .col {
            text-align: left !important;
        }

        .shipping {
            flex: 1 1 50%;
        }

        .summary ul {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .summary ul li {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
        }

        .summary ul li strong {
            font-weight: 600;
        }

        .header-table{
            width: 100%;
            padding: 0;
            border: 0;
            margin-bottom: 16px;
        }

        .header-table td{
            padding: 0;
            border: 0;
        }

        .logo img{
            width: 164px;
        }

        @media print {
            body {
                padding: 0;
            }

            .invoice-container {
                border: none;
                padding: 0;
            }

            .badge {
                background-color: #eaeaea !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .header {
                border-bottom: 1px solid #000;
            }
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <div class="header">
            <table class="header-table">
                <tbody>
                    <tr>
                        <td style="width: 50%">
                            <div class="logo">
                                <img src="{{ siteLogo('dark') }}" alt="@lang('image')">
                            </div>
                        </td>
                        <td style="width: 50%; text-align: right">
                            <h1>@lang('Invoice #'){{ $order->order_number }}</h1>
                            <small>@lang('Date:') {{ showDateTime($order->created_at) }}</small>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="company-info">
                <p><strong>{{ gs('site_name') }}</strong></p>
            </div>
            <div class="status-badges">
                @php echo $order->status_badge @endphp
                @php echo $order->payment_status_badge @endphp
                <span class="badge">@lang('Payment via:') {{ $order->payment_via }}</span>
            </div>
        </div>

        <div class="section items">
            <div class="section-title">@lang('Order Items')</div>
            <table>
                <thead>
                    <tr>
                        <th>@lang('Product')</th>
                        <th>@lang('Unit Price')</th>
                        <th>@lang('Quantity')</th>
                        <th class="text-end">@lang('Total')</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderItems as $orderItem)
                        <tr>
                            <td>
                                <table class="order-item">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <img src="{{ getImageSrc('product', $orderItem->product->main_image ?? '') }}" alt="Product Image">
                                            </td>
                                            <td>
                                                <span class="text">{{ $orderItem->product->name }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                            <td>{{ showAmount($orderItem->price) }}</td>
                            <td>{{ $orderItem->quantity }}</td>
                            <td class="text-end">{{ showAmount($orderItem->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="section">
            <table>
                <tbody>
                    <tr>
                        <td style="width: 50%">
                            <div class="col shipping">
                                <div class="section-title">@lang('Shipping Information')</div>
                                <ul class="info-list">
                                    @php
                                        $shippingAddress = $order->shipping_address;
                                    @endphp
                                    <li><strong>@lang('Name:')</strong> <span>{{ ($shippingAddress->firstname ?? '')  . ' '. ($shippingAddress->lastname ?? '') }}</span></li>
                                    <li><strong>@lang('Address:')</strong> <span>{{ $shippingAddress->address ?? '' }}</span></li>
                                    <li><strong>@lang('City:')</strong> <span>{{ $shippingAddress->city ?? '' }}</span></li>
                                    <li><strong>@lang('State:')</strong> <span>{{ $shippingAddress->state ?? '' }}</span></li>
                                    <li><strong>@lang('Zip:')</strong> <span>{{ $shippingAddress->zip ?? '' }}</span></li>
                                    <li><strong>@lang('Country:')</strong> <span>{{ $shippingAddress->country ?? '' }}</span></li>
                                </ul>
                            </div>
                        </td>
                        <td style="width: 50%">
                            <div class="col summary">
                                <div class="section-title">@lang('Order Summary')</div>
                                <ul>
                                    <li><strong>@lang('Subtotal:')</strong> <span>{{ showAmount($order->subtotal) }}</span></li>
                                    @if ($order->discount > 0)
                                        <li><strong>@lang('Discount:')</strong> <span style="color: green;">-{{ showAmount($order->discount) }}</span></li>
                                    @endif
                                    <li><strong>@lang('Shipping:')</strong> <span>{{ showAmount($order->shipping_charge) }}</span></li>
                                    <li><strong>@lang('Total:')</strong> <span>{{ showAmount($order->total) }}</span></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
