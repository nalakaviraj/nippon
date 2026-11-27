@props(['product'])

<div class="card  custom--card mt-5">
    <div class="card-body">
        <h4 class="mb-4">@lang('Customer Reviews & Comments')</h4>

        @if ($product->reviews->count())
            <div class="row g-4">
                @foreach ($product->reviews as $review)
                    <div class="col-md-6">
                        <div class="border p-3 rounded shadow-sm h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <strong>{{ $review->user->fullname ?? 'Guest' }}</strong>
                                    <p class="text-muted mb-0 small">{{ $review->created_at->format('d M, Y') }}</p>
                                </div>
                                <div class="text-end">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="mb-0">{{ $review->review }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">@lang('No reviews yet. Be the first to leave one!')</div>
        @endif

        @auth
            <form action="{{ route('product.review.store', $product->id) }}" method="POST" class="mt-5">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}" />
                <div class="mb-3">
                    <label for="rating" class="form-label">@lang('Your Rating')</label>
                    <select name="rating" id="rating" class="form-select" required>
                        <option value="">@lang('Select Rating')</option>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                        @endfor
                    </select>
                </div>
                <div class="mb-3">
                    <label for="review" class="form-label">@lang('Your Review')</label>
                    <textarea name="review" id="review" rows="3" class="form-control form--control" required></textarea>
                </div>
                <button class="btn btn--base">@lang('Submit')</button>
            </form>
        @else
            <p class="mt-4">@lang('Please') <a href="{{ route('user.login') }}">@lang('log in')</a> @lang('to leave a review')</p>
        @endauth
    </div>
</div>

@pushOnce('style')
    <style>
        .review-card {
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 1rem;
            transition: 0.2s ease;
        }

        .review-card:hover {
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }
    </style>
@endPushOnce
