@extends('admin.layouts.app')
@section('panel')
    @push('topBar')
        @include('admin.shipping.top_bar')
    @endpush


    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two custom-data-table">
                            <thead>
                                <tr>
                                    <th>@lang('Zone')</th>
                                    <th>@lang('Method')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Min Order Amount')</th>
                                    <th>@lang('Max Order Amount')</th>
                                    <th>@lang('Expected Delivery Days')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Supports COD')</th>
                                    <th>@lang('Actions')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data as $rate)
                                    <tr>
                                        <td>{{ __($rate->zone->name) }}</td>
                                        <td>{{ __($rate->method->name) }}</td>
                                        <td>{{ showAmount($rate->amount) }}</td>
                                        <td>{{ showAmount($rate->min_order_amount) }}</td>
                                        <td>{{ showAmount($rate->max_order_amount) }}</td>
                                        <td>{{ $rate->expected_delivery_days }} @lang('Days')</td>
                                        <td>@php echo $rate->statusBadge @endphp</td>
                                        <td>@php echo $rate->supportsCODBadge @endphp</td>
                                        <td>
                                            <div class="button--group">
                                                <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-has_is_cod="true" data-modal_title="@lang('Edit Rate')" data-resource="{{ $rate }}">
                                                    <i class="la la-pen"></i> @lang('Edit')
                                                </button>

                                                @if ($rate->status == Status::DISABLE)
                                                    <button class="btn btn-sm btn-outline--success confirmationBtn" data-question="@lang('Are you sure to enable this rate?')" data-action="{{ route('admin.shipping.rate.status', $rate->id) }}">
                                                        <i class="la la-eye"></i>@lang('Enable')
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline--danger confirmationBtn" data-question="@lang('Are you sure to disable this rate?')" data-action="{{ route('admin.shipping.rate.status', $rate->id) }}">
                                                        <i class="la la-eye-slash"></i>@lang('Disable')
                                                    </button>
                                                @endif
                                            </div>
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
                @if ($data->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($data) }}
                    </div>
                @endif
            </div><!-- card end -->
        </div>
    </div>



    <x-confirmation-modal />



    <div class="modal fade" id="cuModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cuModalLabel">@lang('Add New Rate')</h5>
                </div>
                <form action="{{ route('admin.shipping.rate.store') }}" method="post">
                    <div class="modal-body">
                        @csrf
                        <div class="row">
                            <div class="form-group col-lg-6">
                                <label for="shipping_zone_id">@lang('Zone')</label>
                                <select name="shipping_zone_id" id="shipping_zone_id" class="form-control" required>
                                    <option value="">@lang('Select Zone')</option>
                                    @foreach ($relationalData['zones']['data'] as $zone)
                                        <option value="{{ $zone->id }}">{{ $zone->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="shipping_method_id">@lang('Method')</label>
                                <select name="shipping_method_id" id="shipping_method_id" class="form-control" required>
                                    <option value="">@lang('Select Class')</option>
                                    @foreach ($relationalData['methods']['data'] as $method)
                                        <option value="{{ $method->id }}">{{ $method->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="amount">@lang('Amount')</label>
                                <div class="input-group">
                                    <input type="number" step="any" class="form-control" id="amount" name="amount" required>
                                    <span class="input-group-text">{{ gs('cur_text') }}</span>
                                </div>
                            </div>

                            <div class="form-group col-lg-6">
                                <label for="min_order_amount">@lang('Min Order Amount')</label>
                                <div class="input-group">
                                    <input type="number" step="any" class="form-control" id="min_order_amount" name="min_order_amount" required>
                                    <span class="input-group-text">{{ gs('cur_text') }}</span>
                                </div>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="max_order_amount">@lang('Max Order Amount')</label>
                                <div class="input-group">
                                    <input type="number" step="any" class="form-control" id="max_order_amount" name="max_order_amount" required>
                                    <span class="input-group-text">{{ gs('cur_text') }}</span>
                                </div>
                            </div>
                            <div class="form-group col-lg-6">
                                <label for="expected_delivery_days">@lang('Expected Delivery Days')</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="expected_delivery_days" name="expected_delivery_days" required>
                                    <span class="input-group-text">@lang('Days')</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <x-search-form placeholder="Search Rate" />
    <button type="button" class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add New Rate')">
        <i class="las la-plus"></i>
        @lang('Add New')
    </button>
@endpush


@push('script-lib')
    <script src="{{ asset('assets/admin/js/cu-modal.js') }}"></script>
@endpush
