@extends('admin.layouts.app')

@section('panel')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">@lang('Select a product type to get started')</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach ($productTypes as $key => $productType)
                        <li class="list-group-item product-type">
                            <a href="{{ route('admin.product.create', ['type' => $key]) }}">
                                @php echo $productType->typeIcon(); @endphp
                                <p class="d-flex flex-column">
                                    <strong>{{ __($productType->title) }}</strong>
                                    <small>{{ __($productType->description) }}</small>
                                </p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection

@push('style')
    <style>
        .product-type:hover {
            transition: all ease-in-out;
            background-color: rgba(0, 0, 0, 0.075);
        }

        .product-type a {
            display: flex;
            gap: 10px;
        }
    </style>
@endpush
