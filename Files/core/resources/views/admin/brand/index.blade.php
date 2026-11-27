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
                                    <th>@lang('Total Products')</th>
                                    <th>@lang('Is Popular')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($brands as $brand)
                                    <tr>
                                        <td>
                                            <div class="user">
                                                <div class="thumb">
                                                    <img src="{{ getImage(getFilePath('brand') . '/' . $brand->logo, getFileSize('brand')) }}" alt="">
                                                </div>
                                                <span class="name">{{ __($brand->name) }}</span>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="badge badge--primary">{{ $brand->total_product }}</span>
                                        </td>

                                        <td>
                                            @if ($brand->is_popular)
                                                <span class="badge badge--info">@lang('Popular')</span>
                                            @else
                                                <span class="badge badge--dark">@lang('Unpopular')</span>
                                            @endif
                                        </td>

                                        <td>
                                            @php echo $brand->statusBadge @endphp
                                        </td>

                                        <td>
                                            <div class="button--group">
                                                <a href="{{ route('admin.brand.edit', $brand->id) }}" class="btn btn-sm btn-outline--primary"><i class="las la-pencil-alt"></i>@lang('Edit')
                                                </a>

                                                @if ($brand->is_popular == Status::ENABLE)
                                                    <button class="btn btn-outline--dark btn-sm confirmationBtn" data-question="@lang('Are you sure to mark the product as unpopular?')" data-action="{{ route('admin.brand.popular.status', $brand->id) }}"><i class="las la-list"></i>@lang('Unpopular')</button>
                                                @else
                                                    <button class="btn btn-outline--info btn-sm confirmationBtn" data-question="@lang('Are you sure to mark the product as popular?')" data-action="{{ route('admin.brand.popular.status', $brand->id) }}"><i class="las la-list-alt"></i>@lang('Popular')</button>
                                                @endif

                                                @if ($brand->status == Status::ENABLE)
                                                    <button class="btn btn-outline--danger btn-sm confirmationBtn" data-question="@lang('Are you sure to disable the brand?')" data-action="{{ route('admin.brand.status', $brand->id) }}"><i class="las la-eye-slash"></i>@lang('Disable')</button>
                                                @else
                                                    <button class="btn btn-outline--success btn-sm confirmationBtn" data-question="@lang('Are you sure to enable the brand?')" data-action="{{ route('admin.brand.status', $brand->id) }}"><i class="las la-eye"></i>@lang('Enable')</button>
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
                @if ($brands->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($brands) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <x-search-form placeholder="Name" />
    <a href="{{ route('admin.brand.add') }}" class="btn btn-outline--primary"><i class="las la-plus"></i>@lang('Add New')</a>
@endpush
