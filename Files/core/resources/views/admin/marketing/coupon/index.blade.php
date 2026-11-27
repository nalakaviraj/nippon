@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Code')</th>
                                    <th>
                                        @lang('Value')
                                        <small>@lang('Amount')/@lang('Percent')</small>
                                    </th>
                                    <th>@lang('Expiry Date')</th>
                                    <th>@lang('Limit Per Coupon')</th>
                                    <th>@lang('Limit Per Customer')</th>
                                    <th>@lang('Total Uses')</th>
                                    <th>@lang('Discount Type')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($coupons as $coupon)
                                    <tr>
                                        <td>{{ $coupon->name }}</td>
                                        <td>{{ $coupon->code }}</td>
                                        <td>{{ $coupon->discount_type == Status::COUPON_DISCOUNT_PERCENT ? (getAmount($coupon->amount) . '%') : showAmount($coupon->amount) }}</td>
                                        <td>
                                            <div>
                                                @if($coupon->expiry_date)
                                                    <strong>{{ showDatetime($coupon->expiry_date, 'd/m/Y') }}</strong>
                                                    <small>@lang('at 00:00:00')</small>
                                                @else
                                                    <span>@lang('No Expiry Date')</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $coupon->limit_per_coupon ?? __('No Limit') }}</td>
                                        <td>{{ $coupon->limit_per_customer ?? __('No Limit')}}</td>
                                        <td>{{ $coupon->total_uses }}</td>
                                        <td>@php echo $coupon->discountTypeBadge; @endphp</td>
                                        <td>@php echo $coupon->statusBadge; @endphp</td>
                                        <td>
                                            <a href="{{ route('admin.marketing.coupon.edit', $coupon->id) }}" class="btn btn-outline--primary btn-sm">
                                                <i class="la la-pencil"></i>
                                                @lang('Edit')
                                            </a>

                                            <x-status-toggle-button
                                                :model="$coupon"
                                                route-name="admin.marketing.coupon.status"
                                            />
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>

                <x-paginate :table="$coupons" />
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <x-search-form placeholder="Search" />
    <a href="{{ route('admin.marketing.coupon.create') }}" class="btn btn-outline--primary"><i class="las la-plus"></i>@lang('Add New')</a>
@endpush
