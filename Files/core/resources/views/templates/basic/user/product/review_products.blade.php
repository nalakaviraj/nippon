@extends('Template::layouts.master')
@section('content')

    <div class="data-table">
        <div class="data-table__header">
            <h5 class="data-table__title">
                {{ __($pageTitle) }}
            </h5>
        </div>

        <div class="data-table__body">
            <div class="table--responsive">
                <table class="table table--custom table--responsive-sm">
                    <thead>
                        <tr>
                            <th>@lang('Name')</th>
                            <th>@lang('Rating')</th>
                            <th>@lang('Status')</th>
                            <th class="text-end">@lang('Action')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td><a class="text-end text-lg-start text--base"
                                        href="{{ route('product.details', $product->slug) }}">{{ $product->name }}</a></td>
                                <td>@php echo $product->review ? $product->review->statusBadge : '<span class="badge badge--warning">' . __('Not reviewed yet') . '</span>'; @endphp</td>
                                <td>
                                    <ul class="ratingStar rating-list mx-auto" data-rating="{{ $product->review?->rating }}"></ul>
                                </td>
                                <td class="text-end">
                                    @if ($product->review)
                                        <button data-rating="{{ $product->review->rating ?? null }}"
                                            data-review="{{ $product->review->review ?? null }}"
                                            data-reject-reason="{{ $product->review->reject_reason ?? null }}"
                                            data-status="{{ $product->review->status ?? null }}"
                                            data-product-name="{{ $product->name }}" data-slug="{{ $product->slug }}"
                                            data-images="{{ json_encode($product->review->images) }}"
                                            class="reviewBtn btn btn--base btn--sm">
                                            <i class="las la-star"></i>
                                            @lang('Reviewed')
                                        </button>
                                    @else
                                        <a href="{{ route('product.details', $product->slug) }}?action=review"
                                            class="btn btn--base btn--sm">
                                            <i class="las la-star"></i>
                                            @lang('Review Now')
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="100%" class="text-center">
                                    <x-empty-message message="No product available to review" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="pagination-wrapper">
        @if ($products->hasPages())
            {{ paginateLinks($products) }}
        @endif
    </div>

    <div class="modal rating-modal custom--modal fade" id="reviewedModal" tabindex="-1" aria-modal="true"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title modalTitle"></h5>

                    <button type="button" class="btn btn--close btn--sm btn-soft--dark" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <div class="content mb-3">
                            <div class="flex-between gap-2">
                                <h6 class="mb-2 fw-500">
                                    @lang('Product Rating')
                                </h6>
                                <a href="" title="@lang('Update Review')" class="btn btn--xsm btn--icon btn-outline--base updateReviewUrl">
                                    <i class="las la-pen"></i>
                                </a>
                            </div>
                            <ul class="rating-list rating-modal-rating myRating d-flex">
                            </ul>
                        </div>
                    </div>
                    <div class="mb-3">
                        <h6 class="mb-2 fw-500">@lang('Review')</h6>
                        <p class="reviewText text-black fs-14"></p>
                    </div>
                    <div class="mb-3 rejectReasonArea d-none">
                        <h6 class="mb-2 fw-500">@lang('Reason of Rejection')</h6>
                        <p class="rejectReasonText text--danger fs-14"></p>
                    </div>
                    <div class="mb-3 imageArea">
                        <h6 class="mb-2 fw-500">@lang('Images')</h6>
                        <div class="images review-images">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .review-images {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .review-images img {
            max-width: 80px !important;
            border-radius: 4px;
            width: 100% !important;
            margin: 0 !important;
        }

        .images.review-images img {
            border: 1px solid hsl(var(--border-color));
            padding: 5px;
        }
    </style>
@endpush

@push('script')
    <script>
        'use strict';
        (function($) {

            let updateReviewRoute = `{{ route('product.details', '__slug__') }}?action=review`;

            $(document).ready(function() {
                $('.reviewBtn').on('click', function() {
                    const modal = $('#reviewedModal');
                    const review = $(this).data('review');
                    const rating = $(this).data('rating');
                    const images = $(this).data('images');
                    const slug = $(this).data('slug');
                    const rejectReason = $(this).data('reject-reason');
                    const status = $(this).data('status');

                    const imagePath = `{{ route('home') }}/{{ getFilePath('reviewImage') }}`;

                    let html = '';
                    $.each(images, function(index, file) {
                        html +=
                            `<img src="${imagePath}/${file}" alt="Image" style="width:200px; margin-right:10px;">`;
                    });

                    if (html) {
                        $('.images').html(html);
                        $('.imageArea').removeClass('d-none');
                    } else {
                        $('.imageArea').addClass('d-none');
                    }

                    updateReviewRoute = updateReviewRoute.replace('__slug__', slug);
                    modal.find('.updateReviewUrl').attr('href', updateReviewRoute);
                    modal.find('.myRating').html(generateRatingHtml(rating));
                    modal.find('.reviewText').html(review);
                    if (status == `{{ Status::REVIEW_REJECTED }}` && rejectReason) {
                        modal.find('.rejectReasonText').text(rejectReason);
                        modal.find('.rejectReasonArea').removeClass('d-none');
                    } else {
                        modal.find('.rejectReasonText').text('');
                        modal.find('.rejectReasonArea').addClass('d-none');
                    }
                    modal.find('.modalTitle').text(`@lang('Review Product'): ` + $(this).data(
                        'product-name'));
                    modal.modal('show');
                });
            });

            $('.ratingStar').each(function() {
                let rating = $(this).data('rating');
                $(this).html(generateRatingHtml(rating));
            });

            function generateRatingHtml(rating) {
                var totalStars = 5;
                var html = '';

                for (var i = 1; i <= totalStars; i++) {
                    if (i <= rating) {
                        html += '<li class="rating-list__item"><i class="fas fa-star"></i></li>';
                    } else {
                        html += '<li class="rating-list__item"><i class="fa-regular fa-star"></i></li>';
                    }
                }
                return html;
            }

        })(jQuery);
    </script>
@endpush
