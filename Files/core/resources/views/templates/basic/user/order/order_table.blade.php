
<div class="data-table">
    <div class="data-table__header">
        <h5 class="data-table__title">
            @lang('Recent Orders')
        </h5>
    </div>
    <div class="data-table__body">
        <div class="table--responsive">
            <table class="table table--custom table--responsive-sm">
                <thead>
                    <tr>
                        <th>@lang('Order Number')</th>
                        <th>@lang('Amount')</th>
                        <th>@lang('Payment Via')</th>
                        <th>@lang('Status')</th>
                        <th>@lang('Payment Status')</th>
                        <th>@lang('Placed At')</th>
                        <th>@lang('Action')</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ showAmount($order->total) }}</td>
                            <td>
                                <strong class="badge badge--base">
                                    {{ $order->paymentVia }}
                                </strong>
                            </td>
                            <td>@php echo $order->statusBadge @endphp</td>
                            <td>@php echo $order->paymentStatusBadge @endphp</td>
                            <td>{{ showDateTime($order->created_at) }}</td>
                            <td>
                                <a href="{{ route('user.order.details', $order->order_number) }}" class="btn btn--icon  btn--base btn--sm">
                                    <i class="las la-desktop"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100%" class="text-center">
                                <x-empty-message message="No order found" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
