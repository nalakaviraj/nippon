@foreach ($reviews as $review)
    <div class="single-review">
        <img class="single-review__thumb"
            src="{{ getImage(getFilePath('userProfile') . '/' . $review->user->image, avatar: true) }}"
            alt="@lang('image')">
        <div class="single-review__content">
            <div class="single-review__content-header">
                <div class="single-review-info">
                    <h6 class="single-review-info__name">
                        {{ __($review->user->fullname) }}
                    </h6>
                    <span class="single-review-info__date">
                        {{ showDatetime($review->created_at, 'F d, Y') }}
                    </span>
                </div>
            </div>
            <div class="single-review__content-body">
                <ul class="rating-list">
                    @php echo displayFormattedRating($review->rating) @endphp
                </ul>
                <p class="single-review__desc">
                    {{ __($review->review) }}
                </p>

                @if (is_array($review->images) && count($review->images))
                    <div class="single-review-images">
                        @foreach ($review->images as $image)
                            <a class="single-review-images__item lightbox-image" data-fancybox="gallery"
                                href="{{ getImage(getFilePath('reviewImage') . '/' . $image, getFileSize('reviewImage')) }}">
                                <img src="{{ getImage(getFilePath('reviewImage') . '/' . $image, getFileSize('reviewImage')) }}"
                                    alt="@lang('image')">
                            </a>
                        @endforeach
                    </div>
                @endif
                @if ($review->productReviewReply)
                    <div class="single-review-reply">
                        <img class="single-review-reply__thumb"
                            src="{{ getImageSrc('adminProfile', $review->productReviewReply->admin->image, true) }}"
                            alt="">
                        <div class="single-review-reply__content">
                            <h6 class="single-review-reply__name">
                                {{ __($review->productReviewReply->admin->name) }}
                            </h6>
                            <p class="single-review-reply__desc">
                                {{ __($review->productReviewReply->comment) }}
                            </p>

                            @if (is_array($review->productReviewReply->images) && count($review->productReviewReply->images))
                                <div class="single-review-reply-images">
                                    @foreach ($review->productReviewReply->images as $image)
                                        <a href="{{ getImage(getFilePath('reviewImage') . '/' . $image, getFileSize('reviewImage')) }}"
                                            class="single-review-reply-images__item lightbox-image"
                                            data-fancybox="gallery">
                                            <img src="{{ getImage(getFilePath('reviewImage') . '/' . $image, getFileSize('reviewImage')) }}"
                                                alt="@lang('image')">
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endforeach
