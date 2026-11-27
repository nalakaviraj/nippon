@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Product')</th>
                                <th>@lang('User')</th>
                                <th>@lang('Rating')</th>
                                <th>@lang('Date')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reviews as $review)
                                <tr  @class(['bg-light' => $review->is_viewed == Status::NO])>
                                    <td>
                                        <a href="{{ route('admin.product.review.index') }}?product={{ $review->product->slug }}">{{ $review->product->name }}</a>
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.product.review.index') }}?user={{ $review->user->username }}">{{ $review->user->username }}</a>
                                    </td>

                                    <td>{{ $review->rating }}</td>

                                    <td>{{ showDateTime($review->created_at, 'd M, Y h:i A') }}</td>

                                    <td>@php echo $review->statusBadge @endphp</td>

                                    <td>
                                        <div class="button-group">
                                            <a href="{{ route('admin.product.review.view', $review->id) }}" type="button" class="btn btn-outline--primary btn-sm">
                                                <i class="la la-desktop"></i>@lang('View')
                                            </a>

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline--danger confirmationBtn"
                                                data-action="{{ route('admin.product.review.delete', $review->id) }}"
                                                data-question="@lang('Are you sure to delete this review you cannot undo!')"
                                                data-id='{{ $review->id }}'>
                                                <i class="la la-trash"></i>@lang('Delete')
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($reviews->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($reviews) }}
                </div>
            @endif

        </div>
    </div>
    </div>
    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <x-search-form />
@endpush
