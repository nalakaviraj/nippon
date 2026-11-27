@php
    $reviewsQuery = App\Models\ProductReview::approved()->where('product_id', $product->id);
    $avgRating = (clone $reviewsQuery)->avg('rating');
    $totalReviews = (clone $reviewsQuery)->count();
    $fourStartCount = (clone $reviewsQuery)->where('rating', 4)->count();
    $threeStartCount = (clone $reviewsQuery)->where('rating', 3)->count();
    $twoStartCount = (clone $reviewsQuery)->where('rating', 2)->count();
    $oneStartCount = (clone $reviewsQuery)->where('rating', 1)->count();
    $fourStartPercent = $totalReviews > 0 ? ($fourStartCount / $totalReviews) * 100 : 0;
    $threeStartPercent = $totalReviews > 0 ? ($threeStartCount / $totalReviews) * 100 : 0;
    $twoStartPercent = $totalReviews > 0 ? ($twoStartCount / $totalReviews) * 100 : 0;
    $oneStartPercent = $totalReviews > 0 ? ($oneStartCount / $totalReviews) * 100 : 0;

    $userReview = App\Models\ProductReview::where('product_id', $product->id)
        ->where('user_id', auth()->id())
        ->first();

    $canReview = App\Models\Product::whereHas('orderItems.order', function ($q) {
        $q->where('user_id', auth()->id())->delivered();
    })
        ->where('id', $product->id)
        ->exists();

    $reviewImages = (clone $reviewsQuery)->with('user')->take(10)->get();
@endphp

@php
    $isGuest = auth()->check() ? false : true;
    $userReviewPayload = $userReview
        ? [
            'rating' => $userReview->rating,
            'review' => $userReview->review,
            'images' => $userReview->images ?? [],
        ]
        : null;
@endphp

<div class="product-details-card">
    <div class="product-details-card__header">
        <h5 class="product-details-card__title">
            @lang('Total Review') ({{ getAmount($product->total_review_calc) }})
        </h5>

        <div class="product-details-card__btns">
            @auth
                @if ($product->total_review_calc > 0)
                    <button type="button" class="btn btn-outline--base btn--sm ai-summary-btn" data-bs-toggle="modal" data-bs-target="#aiReviewSummaryModal" data-product-id="{{ $product->id }}">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        @lang('Summerize Review')
                    </button>
                @endif
            @endauth

            @if ($canReview)
                <button class="btn btn--sm btn--base writeReviewBtn" type="button" data-user_review='@json($userReviewPayload)'>
                    @lang('Write Review')
                </button>
            @elseif($isGuest)
                <a href="{{ route('user.login') }}" class="btn btn--sm btn--base">
                    @lang('Login to review')
                </a>
            @endif
        </div>
    </div>

    <div class="product-details-card__body allReviews">
        @if ($product->reviews()->approved()->count() == 0)
            <x-empty-message message="No reviews yet" />
        @endif
    </div>
    <div class="product-details-card__footer d-none">
        <button class="btn btn-outline--base loadMore">
            <i class="las la-spinner"></i>
            @lang('Load More')
        </button>
    </div>
</div>

@push('modal')
    <div class="modal rating-modal custom--modal " id="reviewModal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        @if ($userReview && $userReview->status == Status::REVIEW_PENDING)
                            @lang('You review under review. Submit again?')
                        @else
                            @lang('Product Review')
                        @endif
                    </h5>

                    <button type="button" class="btn  btn--close btn-soft--dark" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">
                    <form action="{{ route('user.product.review.submit') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="form-group">
                            <div class="content mb-3">
                                <h6 class="mb-2 fw-500">@lang('Rate this product')</h6>
                                <div class="rating_wrapper">
                                    <div class="rating-group">
                                        <input disabled="" checked="" class="rating__input" name="rating" id="rating3-none" value="0" type="radio">
                                        <label class="rating__label" for="rating3-1"><i class="rating__icon rating__icon--star fa fa-star"></i></label>
                                        <input class="rating__input" name="rating" id="rating3-1" value="1" type="radio">
                                        <label class="rating__label" for="rating3-2"><i class="rating__icon rating__icon--star fa fa-star"></i></label>
                                        <input class="rating__input" name="rating" id="rating3-2" value="2" type="radio">
                                        <label class="rating__label" for="rating3-3"><i class="rating__icon rating__icon--star fa fa-star"></i></label>
                                        <input class="rating__input" name="rating" id="rating3-3" value="3" type="radio">
                                        <label class="rating__label" for="rating3-4"><i class="rating__icon rating__icon--star fa fa-star"></i></label>
                                        <input class="rating__input" name="rating" id="rating3-4" value="4" type="radio">
                                        <label class="rating__label" for="rating3-5"><i class="rating__icon rating__icon--star fa fa-star"></i></label>
                                        <input class="rating__input" name="rating" id="rating3-5" value="5" type="radio">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form--label">@lang('Describe your experiences')</label>
                            <textarea class="form-control form--control" name="review" placeholder="@lang('Write your experiences')" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="fileUpload-1" class="form--label">@lang('Upload Image')</label>
                            <div class="review-upload-file">
                                <div id="fileUpload" class="file-container">
                                    <label class="file-upload" for="fileUpload-1">
                                        <input type="file" id="fileUpload-1" name="images[]" multiple="" hidden="" accept=".jpg, .jpeg, .png">
                                        <span class="text">
                                            <i class="fas fa-upload"></i>
                                            @lang('Upload Photo')(@lang('up to 3'))
                                        </span>

                                        <div class="preview-thumbs"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-4">
                            <button class="btn btn--base w-100">@lang('Submit')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endpush

@push('style')
    <style>
        .file-upload {
            display: flex;
            align-items: center;
            padding: 6px;
            border-radius: 12px;
            border: 1px solid hsl(var(--border-color));
            cursor: pointer;
        }

        .preview-thumbs {
            display: flex;
            align-content: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .preview-thumbs .preview-item {
            width: 60px;
            height: 60px;
            padding: 0px;
            border-radius: 8px;
            position: relative;
            flex: 0 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .preview-thumbs .preview-item:not(:last-child) {
            margin-right: 12px;
        }

        .preview-thumbs .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: inherit;
            border: 1px solid hsl(var(--border-color));
        }

        .preview-thumbs .preview-item .remove {
            position: absolute;
            top: -7px;
            right: -7px;
            cursor: pointer;
            line-height: 1;
            border: 1px solid hsl(var(--border-color));
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 12px;
            background: hsl(var(--white));
            margin: 0;
            padding: 0;
            transition: all 0.3s
        }

        .preview-thumbs .preview-item .remove:hover {
            background: hsl(var(--danger));
            border-color: hsl(var(--danger));
            color: hsl(var(--white));
        }

        .preview-thumbs .preview-item .remove::before {
            content: "\f00d";
            font-style: normal;
            font-variant: normal;
            text-rendering: auto;
            line-height: 1;
            font-family: 'Line Awesome Free';
            font-weight: 900;
        }

        .file-upload:has(.preview-item) .text {
            display: none;
        }

        .rating_wrapper .rating-group {
            display: -webkit-inline-box;
            display: -ms-inline-flexbox;
            display: inline-flex;
        }

        .rating_wrapper .rating__input {
            position: absolute !important;
            left: -9999px !important;
        }

        .rating_wrapper .rating__label {
            cursor: pointer;
            padding: 0 0.1em;
            font-size: 16px;
        }

        .rating_wrapper .rating__icon--star {
            color: orange;
        }

        .rating_wrapper .rating__input:checked~.rating__label .rating__icon--star {
            color: #ddd;
        }

        .rating_wrapper .rating-group:hover .rating__label .rating__icon--star {
            color: orange;
        }

        .rating_wrapper .rating__input:hover~.rating__label .rating__icon--star {
            color: #ddd;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            let modal = $('#reviewModal');

            $(document).on('click', '.writeReviewBtn', function() {
                let userReview = $(this).data('user_review') || null;
                const preview = modal.find('.preview-thumbs');
                const fileInput = modal.find('input[type="file"][name="images[]"]');
                const reviewImageBase = "{{ asset(getFilePath('reviewImage')) }}/";

                preview.html('');
                fileInput.val('');

                if (typeof userReview === 'string') {
                    try {
                        userReview = JSON.parse(userReview);
                    } catch (e) {
                        userReview = null;
                    }
                }

                if (userReview && userReview.rating) {
                    modal.find('input[name=rating][value="' + userReview.rating + '"]').prop('checked', true);
                    modal.find('textarea[name=review]').val(userReview.review);

                    if (Array.isArray(userReview.images) && userReview.images.length) {
                        userReview.images.forEach(function(imageName) {
                            if (!imageName) return;
                            let item = $('<div>', {
                                class: 'preview-item position-relative'
                            });
                            let img = $('<img>', {
                                src: reviewImageBase + imageName,
                                alt: 'review-image'
                            });
                            let remove = $('<span>', {
                                class: 'remove',
                                text: ''
                            });
                            let hidden = $('<input>', {
                                type: 'hidden',
                                name: 'existing_images[]',
                                value: imageName,
                                class: 'existing-image-input'
                            });

                            remove.on('click', function(e) {
                                item.remove();
                                e.preventDefault();
                                e.stopImmediatePropagation();
                            });

                            item.append(img).append(remove).append(hidden);
                            preview.append(item);
                        });
                    }
                } else {
                    modal.find('input[name=rating][value="0"]').prop('checked', true);
                    modal.find('textarea[name=review]').val('');
                }
                modal.modal('show');
            });

            if (window.location.search.indexOf('action=review') !== -1) {
                setTimeout(function() {
                    $('.writeReviewBtn').first().trigger('click');
                    const newUrl = window.location.pathname;
                    window.history.replaceState({}, document.title, newUrl);
                }, 500);
            }


            let currentPage = 1;
            $(document).on('click', '.loadMore', function() {
                let url = "{{ route('product.load.review', $product->id) }}?page=" + currentPage;
                let $btn = $(this);
                $btn.attr('disabled', true).find('i').addClass('la-spin');
                $.get(url, function(res) {
                    $btn.attr('disabled', false).find('i').removeClass('la-spin');
                    if (res.status == 'success') {
                        console.log(res);

                        $('.allReviews').append(res.data.view);
                        loadMagnificPopup();
                        if (res.data.is_last_page) {
                            $btn.parent().remove();
                            return false;
                        }

                        if (currentPage == 1) {
                            $btn.parent().removeClass('d-none');
                        }
                        currentPage++;
                    }
                }).fail(function() {
                    $btn.attr('disabled', false).find('i').removeClass('la-spin');
                });
            });

            $('.loadMore').trigger('click');

            $('.file-upload input[type="file"]').on('change', function(e) {
                let preview = $('.preview-thumbs');
                preview.html('');

                let files = e.target.files;


                if (files.length > 3) {
                    notify('error', 'You can upload max 3 image');
                    $(this).val('');
                    return;
                }

                if (files.length > 0) {
                    $.each(files, function(i, file) {
                        if (/^image\//.test(file.type)) {
                            let reader = new FileReader();
                            reader.onload = function(e) {
                                let item = $('<div>', {
                                    class: 'preview-item position-relative'
                                });
                                let img = $('<img>', {
                                    src: e.target.result
                                });
                                let remove = $('<span>', {
                                    class: 'remove',
                                    text: ''
                                });

                                remove.on('click', function(e) {
                                    item.remove();
                                    e.preventDefault();
                                    e.stopImmediatePropagation();
                                });

                                item.append(img).append(remove);
                                preview.append(item);
                            };
                            reader.readAsDataURL(file);
                        } else {
                            let item = $('<div>', {
                                class: 'preview-item'
                            });
                            let fileName = $('<div>', {
                                text: file.name,
                                class: 'file-name'
                            });
                            let remove = $('<span>', {
                                class: 'remove',
                                text: '×'
                            });

                            remove.on('click', function(e) {
                                item.remove();
                                e.preventDefault();
                                e.stopImmediatePropagation();
                            });

                            item.append(fileName).append(remove);
                            preview.append(item);
                        }
                    });
                }
            });
        })(jQuery);
    </script>
@endpush
