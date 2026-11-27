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
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Discount Type')</th>
                                    <th>@lang('Priority')</th>
                                    <th>@lang('Total Products')</th>
                                    <th>@lang('Apply Once Per Cart')</th>
                                    <th>@lang('Start At')</th>
                                    <th>@lang('End At')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($offers as $offer)
                                    <tr>
                                        <td>{{ $offer->name }}</td>
                                        <td>{{ showAmount($offer->amount) }}</td>
                                        <td>{!! $offer->discountTypeBadge !!}</td>
                                        <td>{{ $offer->priority }}</td>
                                        <td>{{ $offer->products_count }}</td>
                                        <td>
                                            <span class="badge badge--{{ $offer->apply_once_per_cart ? 'success' : 'dark' }}">
                                                {{ $offer->apply_once_per_cart ? __('Yes') : __('No') }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($offer->start_at)
                                                <span>{{ showDateTime($offer->start_at, 'd M Y') }}</span>
                                            @else
                                                <span class="text-muted">@lang('N/A')</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($offer->end_at)
                                                <span>{{ showDateTime($offer->end_at, 'd M Y') }}</span>
                                            @else
                                                <span class="text-muted">@lang('N/A')</span>
                                            @endif
                                        </td>
                                        <td>@php echo $offer->statusBadge @endphp</td>
                                        <td>
                                            <a href="{{ route('admin.marketing.offer.edit', $offer->id) }}" class="btn btn-outline--primary btn-sm">
                                                <i class="la la-pencil"></i> @lang('Edit')
                                            </a>
                                            <x-status-toggle-button
                                                :model="$offer"
                                                route-name="admin.marketing.offer.status"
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

                <x-paginate :table="$offers" />
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <x-search-form placeholder="Search" />
    <a href="{{ route('admin.marketing.offer.create') }}" class="btn btn-outline--primary">
        <i class="las la-plus"></i> @lang('Add New')
    </a>
@endpush
