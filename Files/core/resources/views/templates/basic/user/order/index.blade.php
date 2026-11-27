@extends('Template::layouts.master')
@section('content')
<div class="data-table">
    <div class="data-table__header">
        <h5 class="data-table__title">
            {{ __($pageTitle) }}
        </h5>
        <form class="data-table__search">
            <div class="input-group input--group">
                <input type="search" name="search" value="{{ request()->search }}" class="form-control form--control"
                    placeholder="@lang('Order Number')">
                <button type="submit" class="input-group-text">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-search-icon lucide-search">
                        <path d="m21 21-4.34-4.34"></path>
                        <circle cx="11" cy="11" r="8"></circle>
                    </svg>
                </button>
            </div>
        </form>

        <div class="dashboard-filter">
            <a href="{{ route('user.order.index') }}"
                class="dashboard-filter__link {{ menuActive('user.order.index') }}">
                @lang('All Orders')
            </a>
            <a href="{{ route('user.order.pending') }}"
                class="dashboard-filter__link {{ menuActive('user.order.pending') }}">
                @lang('Pending')
            </a>
            <a href="{{ route('user.order.processing') }}"
                class="dashboard-filter__link {{ menuActive('user.order.processing') }}">
                @lang('Processing')
            </a>
            <a href="{{ route('user.order.completed') }}"
                class="dashboard-filter__link {{ menuActive('user.order.completed') }}">
                @lang('Completed')
            </a>
            <a href="{{ route('user.order.cancelled') }}"
                class="dashboard-filter__link {{ menuActive('user.order.cancelled') }}">
                @lang('Cancelled')
            </a>
            <a href="{{ route('user.order.unpaid') }}"
                class="dashboard-filter__link {{ menuActive('user.order.unpaid') }}">
                @lang('Unpaid')
            </a>
        </div>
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

@if ($orders->hasPages())
    <div class="pagination-wrapper">
        {{ paginateLinks($orders) }}
    </div>
@endif



@endsection
