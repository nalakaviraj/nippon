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
                                    <th>@lang('Total Products')</th>
                                    <th>@lang('Start At')</th>
                                    <th>@lang('End At')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($campaigns as $campaign)
                                    <tr>
                                        <td>{{ $campaign->name }}</td>
                                        <td>{{ showAmount($campaign->amount) }}</td>
                                        <td>{!! $campaign->discountTypeBadge !!}</td>
                                        <td>{{ $campaign->products_count }}</td>
                                        <td>
                                            @if ($campaign->start_at)
                                                <span>{{ showDateTime($campaign->start_at, 'd M Y') }}</span>
                                            @else
                                                <span class="text-muted">@lang('N/A')</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($campaign->end_at)
                                                <span>{{ showDateTime($campaign->end_at, 'd M Y') }}</span>
                                            @else
                                                <span class="text-muted">@lang('N/A')</span>
                                            @endif
                                        </td>
                                        <td>@php echo $campaign->statusBadge @endphp</td>
                                        <td>
                                            <a href="{{ route('admin.marketing.campaign.edit', $campaign->id) }}"
                                                class="btn btn-outline--primary btn-sm">
                                                <i class="la la-pencil"></i> @lang('Edit')
                                            </a>
                                            <x-status-toggle-button :model="$campaign"
                                                route-name="admin.marketing.campaign.status" />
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

                <x-paginate :table="$campaigns" />
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <x-search-form placeholder="Search" />
    <a href="{{ route('admin.marketing.campaign.create') }}" class="btn btn-outline--primary">
        <i class="las la-plus"></i> @lang('Add New')
    </a>
@endpush
