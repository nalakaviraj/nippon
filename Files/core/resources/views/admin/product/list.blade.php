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
                                    <th>@lang('Type')</th>
                                    <th>@lang('Stock')</th>
                                    <th>@lang('Tax Status')</th>
                                    <th>@lang('Price')</th>
                                    <th>@lang('SKU')</th>
                                    <th>@lang('Status')</th>
                                    @if (request()->routeIs('admin.product.top_selling'))
                                        <th>@lang('Total Sold')</th>
                                    @endif
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                    <tr>
                                        <td>
                                            <!-- Product Card -->
                                            <div class="d-flex flex-wrap flex-md-nowrap gap-2 justify-content-lg-start justify-content-end">
                                                <!-- Product Image -->
                                                <div class="table-thumb">
                                                    <img src="{{ getImageSrc('product', $product->main_image ?? '') }}" alt="@lang('image')">
                                                </div>

                                                <div>
                                                    <span class="d-block"> {{ strLimit($product->name, 30) }}</span>

                                                    <small class="text-muted d-block category-wrapper">
                                                        @lang('Categories'): {{ $product->showCategories(2) }}
                                                    </small>

                                                    @if ($product->status == Status::YES)
                                                        <a href="{{ route('product.details', $product->slug) }}" target="_blank" class="text-muted small color--small text-decoration-underline">@lang('View in shop')</a>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td>@php echo $product->productTypeBadge; @endphp</td>
                                        <td>
                                            @if ($product->isSimple() || $product->isExternal())
                                                @if ($product->doNotTrackInventory())
                                                    <i class="las la-infinity"></i>
                                                @else
                                                    {{ $product->stock_quantity }}
                                                @endif
                                            @else
                                                @if ($product->isVariable())
                                                    <div class="product-variations">
                                                        @php
                                                            // here
                                                            $variations = $product->variations;

                                                            foreach ($variations as $variation) {
                                                                echo $variation->getName() . ' : ' . ($variation->trackInventory() ? $variation->stock_quantity : '<i class="las la-infinity"></i>') . '<br/>';
                                                            }
                                                        @endphp
                                                    </div>
                                                @else
                                                    {{ $product->groupedProducts->sum('stock_quantity') }}
                                                @endif
                                            @endif
                                        </td>
                                        <td>{{ $product?->tax_status ?? 'N/A' }}</td>
                                        <td>
                                            <x-product.price :variations="$product->variations" :product="$product" />
                                        </td>
                                        <td>{{ $product->sku ?? 'N/A' }}</td>
                                        <td>@php echo $product->statusBadge; @endphp</td>
                                        @if (request()->routeIs('admin.product.top_selling'))
                                            <td>{{ $product->total_sold ?? 0 }} {{ $product?->stockUnit?->name }}</td>
                                        @endif
                                        <td>
                                            <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-sm btn-outline--primary">
                                                <i class="las la-pen"></i>@lang('Edit')
                                            </a>

                                            <x-status-toggle-button :model="$product" route-name="admin.product.status" />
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

                <x-paginate :table="$products" />
            </div>
        </div>
    </div>
    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <x-search-form placeholder="Search" />
    <a href="{{ route('admin.product.create') }}" class="btn btn-sm btn-outline--primary"><i class="las la-plus"></i>@lang('Add New')</a>
@endpush

@push('style')
    <style>
        .table-thumb {
            width: 75px;
            height: 75px;
            object-position: center;
            object-fit: contain;
            border-radius: 0.3rem;
            border: 1px solid #ebebeb;
            position: relative;
            padding: 3px;
            background: #fff;
        }

        .table-thumb img {
            width: 100%;
            height: 100%;
            object-position: center;
            object-fit: fill;
            border-radius: 0.3rem;
        }

        .product-variations {
            max-height: 100px;
            max-width: 200px;
            overflow: auto;
        }
    </style>
@endpush
