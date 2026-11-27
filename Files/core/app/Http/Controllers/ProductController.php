<?php

namespace App\Http\Controllers;

use App\Constants\Status;
use App\Lib\AiGenerator;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function quickView($productSlug)
    {
        $product = Product::active()->where('slug', $productSlug)->first();

        if (!$product) {
            $notify[] = ['No product found'];
            return responseError('no_product_found', $notify);
        }

        if (request()?->as_json) {
            $notify[] = ['Product json data'];
            return responseSuccess('product_data', $notify, ['product' => $product]);
        }

        $view = view('components.product.quick-view', compact('product'))->render();

        $notify[] = ['Quick view of product'];
        return responseSuccess('quick_view_product', $notify, [
            'view' => $view,
        ]);
    }

    public function categories($slug = null)
    {
        $pageTitle = 'Categories';
        $categories = Category::active()->isParent()->paginate(getPaginate());

        if ($slug) {
            return $this->_products($slug);
        }

        return view('Template::categories', compact('pageTitle', 'categories'));
    }

    public function brands($slug = null)
    {
        $pageTitle = 'Brands';

        $brands = Brand::active()->orderBy('id', 'DESC')->paginate(getPaginate());
        if ($slug) {
            return $this->_products(brandSlug: $slug);
        }

        $sections    = Page::where('tempname', activeTemplate())->where('slug', 'brands')->first();

        return view('Template::brands', compact('pageTitle', 'brands', 'sections'));
    }

    public function offers($id)
    {
        $offer = Offer::running()->where('id', $id)->firstOrFail();
        $offer = [$offer->id];
        return $this->_products(offer: $offer);
    }

    public function loadProductReview($id)
    {
        $reviews = ProductReview::approved()->where('product_id', $id)->with('user', 'productReviewReply')->orderBy('id', 'desc')->paginate(getPaginate());
        $view = view('components.review.reviews', compact('reviews'))->render();
        $isLastPage = !$reviews->hasMorePages();
        $notify[] = ['Product review'];
        return responseSuccess('product_review', $notify, [
            'view'         => $view,
            'is_last_page' => $isLastPage,
        ]);
    }

    public function aiReviewSummary(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'prompt'     => 'nullable|string|max:2000',
        ]);

        $product = Product::select('id', 'name')->findOrFail($request->product_id);

        $reviewsQuery = ProductReview::approved()->where('product_id', $product->id);
        $totalReviews = (clone $reviewsQuery)->count();

        if ($totalReviews < 1) {
            return responseError('no_reviews', [['No reviews found for this product']]);
        }

        $avgRating = round((float) (clone $reviewsQuery)->avg('rating'), 2);
        $reviews   = (clone $reviewsQuery)->orderBy('id', 'desc')->take(80)->get(['rating', 'review']);

        $reviewLines = [];
        $maxChars    = 8000;
        $charCount   = 0;

        foreach ($reviews as $review) {
            $text   = trim((string) $review->review);
            $rating = $review->rating ? (int) $review->rating : null;

            if ($text === '' && !$rating) {
                continue;
            }

            $line = $rating ? "Rating: {$rating}/5" : "Rating: N/A";
            if ($text !== '') {
                $line .= ". Review: {$text}";
            }

            $line = preg_replace('/\s+/', ' ', $line);
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $lineLen = function_exists('mb_strlen') ? mb_strlen($line) : strlen($line);
            if (($charCount + $lineLen + 2) > $maxChars) {
                break;
            }

            $reviewLines[] = $line;
            $charCount += $lineLen + 2;

            if (count($reviewLines) >= 60) {
                break;
            }
        }

        if (empty($reviewLines)) {
            return responseError('no_review_text', [['No review text available for summarization']]);
        }

        $reviewsText = implode("\n", array_map(fn($line) => "- {$line}", $reviewLines));
        $userPrompt  = trim((string) $request->prompt);

        if ($userPrompt === '') {
            $userPrompt = 'Summarize whether this product is good or bad and if it is worth buying.';
        }

        $finalPrompt = "Product: {$product->name}\n" .
            "Average rating: {$avgRating} out of 5 based on {$totalReviews} reviews.\n" .
            "The following are recent customer reviews:\n" .
            "{$reviewsText}\n\n" .
            "Instruction: {$userPrompt}\n\n" .
            "Return a concise summary with: Overall sentiment, Key pros, Key cons, and a final verdict (Buy/Maybe/Avoid).";

        $result = AiGenerator::generateDefault(
            'You are a product review analyst. Use only the provided reviews. Output concise plain text only.',
            $finalPrompt,
            [
                'temperature' => 0.4,
                'maxTokens'   => 512,
            ]
        );

        if (($result['code'] ?? '') === 'missing_api_key') {
            return responseError('missing_api_key', [[$result['message'] ?? 'API key is missing']]);
        }

        if (($result['status'] ?? 'error') !== 'success') {
            return responseError('ai_failed', [[$result['message'] ?? 'Failed to generate summary']]);
        }

        $summary = trim((string) ($result['content'] ?? ''));
        if ($summary === '') {
            return responseError('ai_empty', [['No summary generated']]);
        }

        $notify[] = ['AI summary generated'];
        return responseSuccess('ai_summary', $notify, [
            'summary' => $summary,
            'meta'    => [
                'product_id'    => $product->id,
                'product_name'  => $product->name,
                'total_reviews' => $totalReviews,
                'avg_rating'    => $avgRating,
            ],
        ]);
    }

    public function aiChat(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'message'    => 'required|string|max:1000',
        ]);

        $product = Product::with([
            'variations.attributeValues',
            'groupedProducts.groupedProduct',
        ])->findOrFail($request->product_id);

        $message = trim((string) $request->message);
        if ($message === '') {
            return responseError('empty_message', [['Message is required']]);
        }

        $currencyText = gs('cur_text') ?? '';
        $currencySym  = gs('cur_sym') ?? '';

        $contextLines = [];
        $contextLines[] = "Product name: {$product->name}";
        $contextLines[] = "Product type: {$product->product_type}";
        if ($currencyText || $currencySym) {
            $contextLines[] = "Currency: {$currencyText} {$currencySym}";
        }

        if (!is_null($product->regular_price) || !is_null($product->sale_price)) {
            $contextLines[] = "Base price: regular {$product->regular_price}, sale {$product->sale_price}, current {$product->price}";
        } else {
            $contextLines[] = "Base price: current {$product->price}";
        }

        $shortDescription = $this->cleanText($product->short_description ?? '', 400);
        if ($shortDescription !== '') {
            $contextLines[] = "Short description: {$shortDescription}";
        }

        $description = $this->cleanText($product->description ?? '', 1200);
        if ($description !== '') {
            $contextLines[] = "Description: {$description}";
        }

        $specLines = [];
        $specKeys  = $product->specifications?->key ?? [];
        $specVals  = $product->specifications?->value ?? [];
        foreach ($specKeys as $idx => $key) {
            $value = $specVals[$idx] ?? null;
            if ($key && $value) {
                $specLines[] = trim($key) . ': ' . trim($value);
            }
        }
        if (!empty($specLines)) {
            $contextLines[] = "Specifications: " . implode('; ', array_slice($specLines, 0, 20));
        }

        if ($product->variations->isNotEmpty()) {
            $variationLines = [];
            foreach ($product->variations->take(25) as $variation) {
                $name = $variation->getName();
                $name = $name !== '' ? $name : 'Variation';
                $variationLines[] = "{$name} | regular {$variation->regular_price}, sale {$variation->sale_price}, current {$variation->price}" .
                    ($variation->sku ? ", sku {$variation->sku}" : '');
            }
            if (!empty($variationLines)) {
                $contextLines[] = "Variations: " . implode(' || ', $variationLines);
            }
        }

        if ($product->groupedProducts->isNotEmpty()) {
            $groupLines = [];
            foreach ($product->groupedProducts->take(20) as $grouped) {
                $groupProduct = $grouped->groupedProduct;
                if ($groupProduct) {
                    $groupLines[] = "{$groupProduct->name} | price {$groupProduct->price}";
                }
            }
            if (!empty($groupLines)) {
                $contextLines[] = "Grouped items: " . implode(' || ', $groupLines);
            }
        }

        $reviewsQuery = ProductReview::approved()->where('product_id', $product->id);
        $totalReviews = (clone $reviewsQuery)->count();
        $avgRating    = round((float) (clone $reviewsQuery)->avg('rating'), 2);
        if ($totalReviews > 0) {
            $contextLines[] = "Reviews: {$totalReviews} reviews, average rating {$avgRating}/5.";

            $reviewLines = [];
            $reviews = (clone $reviewsQuery)->orderBy('id', 'desc')->take(20)->get(['rating', 'review']);
            foreach ($reviews as $review) {
                $text = $this->cleanText($review->review ?? '', 180);
                $rating = $review->rating ? (int) $review->rating : null;
                if ($text === '' && !$rating) {
                    continue;
                }
                $line = $rating ? "Rating {$rating}/5" : "Rating N/A";
                if ($text !== '') {
                    $line .= ": {$text}";
                }
                $reviewLines[] = $line;
            }
            if (!empty($reviewLines)) {
                $contextLines[] = "Recent review snippets: " . implode(' || ', $reviewLines);
            }
        }

        $context = implode("\n", $contextLines);

        $finalPrompt = "You are a helpful product assistant. Use the product data provided below as the main source for product-specific claims. " .
    "If the user asks whether this product is compatible, suitable, or can fit with another item, vehicle, model, brand, size, use case, or requirement, analyze the available product data carefully. " .
    "If the product data clearly confirms compatibility, answer confidently. " .
    "If the product data clearly shows it is not compatible, explain why. " .
    "If compatibility cannot be confirmed from the provided data, do not simply say you don't know. Instead, explain what information is missing, give practical guidance on how the user can verify it, and mention the key specifications they should compare. " .
    "You may provide general product-related advice, but clearly separate confirmed product facts from general guidance. " .
    "Ask only one useful clarifying follow-up question when needed. " .
    "Respond in the same language as the user's question.\n\n" .
    "PRODUCT DATA:\n{$context}\n\n" .
    "USER QUESTION:\n{$message}\n\n" .
    "Answer naturally, concisely, and helpfully. Focus on product-related details. Avoid saying only that you don't know.";

        $result = AiGenerator::generateDefault(
            'You are a product assistant. Use provided product data for specifics, but if details are missing, give general guidance and ask a clarifying question. Output concise plain text only.',
            $finalPrompt,
            [
                'temperature' => 0.4,
                'maxTokens'   => 512,
            ]
        );

        if (($result['code'] ?? '') === 'missing_api_key') {
            return responseError('missing_api_key', [[$result['message'] ?? 'API key is missing']]);
        }

        if (($result['status'] ?? 'error') !== 'success') {
            return responseError('ai_failed', [[$result['message'] ?? 'Failed to generate response']]);
        }

        $reply = trim((string) ($result['content'] ?? ''));
        if ($reply === '') {
            return responseError('ai_empty', [['No response generated']]);
        }

        if (preg_match('/\b(do not have|don\'t have|no information|not enough information|cannot find|don\'t know)\b/i', $reply)) {
            $reply = "I may not have specific durability data for this exact product, but I can still help. " .
                "In general, durability depends on materials, build quality, brand reputation, warranty terms, and real user reviews. " .
                "If you're concerned, check the product specifications and reviews, and look for warranty/return coverage. " .
                "What kind of usage or driving conditions do you expect (daily city use, heavy load, or long highway trips)?";
        }

        $notify[] = ['AI chat response'];
        return responseSuccess('ai_chat', $notify, [
            'reply' => $reply,
        ]);
    }


    private function cleanText(string $text, int $limit = 500): string
    {
        $plain = strip_tags(html_entity_decode($text, ENT_QUOTES | ENT_HTML5));
        $plain = preg_replace('/\s+/', ' ', $plain);
        $plain = trim($plain);
        if ($plain === '') {
            return '';
        }

        $len = function_exists('mb_strlen') ? mb_strlen($plain) : strlen($plain);
        if ($len <= $limit) {
            return $plain;
        }

        return function_exists('mb_substr')
            ? mb_substr($plain, 0, $limit) . '...'
            : substr($plain, 0, $limit) . '...';
    }

    private function filterProducts($products)
    {
        $request = request();

        $products->when($request->search, function ($query) use ($request) {
            $query->where(function ($q) use ($request) {
                $q->where('products.name', 'like', '%' . $request->search . '%')
                    ->orWhere('products.slug', 'like', '%' . $request->search . '%')
                    ->orWhere('products.short_description', 'like', '%' . $request->search . '%')
                    ->orWhere('products.description', 'like', '%' . $request->search . '%');
            });
        });

        if ($request->rating) {
            $products->whereIn('products.id', function ($query) use ($request) {
                $query->from('product_reviews')
                    ->select('product_id')
                    ->where('status', \App\Constants\Status::REVIEW_APPROVED)
                    ->groupBy('product_id')
                    ->havingRaw('AVG(rating) >= ?', [(float) $request->rating]);
            });
        }

        $products->when(request()->brand, function ($query) {
            $query->whereIn('brand_id', request()->brand);
        });

        $products->when($request->brand_select && empty($request->brand), function ($query) use ($request) {
            $query->where('brand_id', $request->brand_select);
        });

        $products->when($request->vehicle_year, function ($query) use ($request) {
            $query->where('vehicle_year', $request->vehicle_year);
        });

        $products->when($request->vehicle_model, function ($query) use ($request) {
            $query->where('vehicle_model', $request->vehicle_model);
        });

        $products->when($request->vehicle_engine, function ($query) use ($request) {
            $query->where('vehicle_engine', $request->vehicle_engine);
        });

        $products->when($request->vehicle_engine_type, function ($query) use ($request) {
            $query->where('vehicle_engine_type', $request->vehicle_engine_type);
        });

        $priceData = $this->getMinMaxPrice($products);

        $products->when(request()->min_price, function ($query) {
            $min = request()->min_price;
            $max = request()->max_price;

            $query->where(function ($q) use ($min, $max) {
                $q->whereBetween('products.sale_price', [$min, $max])
                    ->orWhereBetween('products.regular_price', [$min, $max])
                    ->orWhereHas('variations', function ($v) use ($min, $max) {
                        $v->whereBetween('sale_price', [$min, $max])
                            ->orWhereBetween('regular_price', [$min, $max]);
                    })
                    ->orWhereHas('groupedProducts.groupedProduct', function ($gp) use ($min, $max) {
                        $gp->whereBetween('sale_price', [$min, $max])
                            ->orWhereBetween('regular_price', [$min, $max])
                            ->orWhereHas('variations', function ($v) use ($min, $max) {
                                $v->whereBetween('sale_price', [$min, $max])
                                    ->orWhereBetween('regular_price', [$min, $max]);
                            });
                    });
            });
        });

        $sortBy = $request->sort_by ?? 'new_release';
        $products = $this->sort($products, $sortBy);


        $products = $products->paginate(getPaginate());


        return [
            'products' => $products,
            'minPrice' => $priceData['min'] ?? 0,
            'maxPrice' => $priceData['max'] ?? 1000,
        ];
    }

    private function sort($products, $sortBy)
    {
        $priceExpr = "
            CASE
                -- For grouped products: get minimum price from all grouped products (including their variations)
                WHEN (
                    SELECT COUNT(*)
                    FROM product_groupeds pg
                    WHERE pg.product_id = products.id
                ) > 0 THEN (
                    SELECT MIN(
                        CASE
                            -- If grouped product has variations
                            WHEN (
                                SELECT COUNT(*)
                                FROM product_variations v
                                WHERE v.product_id = pg.grouped_product_id
                            ) > 0 THEN (
                                SELECT MIN(
                                    CASE
                                        WHEN v2.sale_price > 0 THEN v2.sale_price
                                        ELSE v2.regular_price
                                    END
                                )
                                FROM product_variations v2
                                WHERE v2.product_id = pg.grouped_product_id
                            )
                            -- If grouped product is a simple product
                            WHEN pg_product.sale_price > 0 THEN pg_product.sale_price
                            ELSE pg_product.regular_price
                        END
                    )
                    FROM product_groupeds pg
                    INNER JOIN products pg_product ON pg.grouped_product_id = pg_product.id
                    WHERE pg.product_id = products.id
                )
                -- For products with variations (but not grouped)
                WHEN (
                    SELECT MIN(
                        CASE
                            WHEN v.sale_price > 0 THEN v.sale_price
                            ELSE v.regular_price
                        END
                    )
                    FROM product_variations v
                    WHERE v.product_id = products.id
                ) IS NOT NULL THEN (
                    SELECT MIN(
                        CASE
                            WHEN v.sale_price > 0 THEN v.sale_price
                            ELSE v.regular_price
                        END
                    )
                    FROM product_variations v
                    WHERE v.product_id = products.id
                )
                -- For simple products
                WHEN sale_price > 0 THEN sale_price
                ELSE regular_price
            END
        ";

        $discountExpr = "
            CASE
                -- For grouped products: take max discount from grouped products/variations
                WHEN (
                    SELECT COUNT(*)
                    FROM product_groupeds pg
                    WHERE pg.product_id = products.id
                ) > 0 THEN (
                    SELECT MAX(
                        CASE
                            WHEN (
                                SELECT COUNT(*)
                                FROM product_variations v
                                WHERE v.product_id = pg.grouped_product_id
                            ) > 0 THEN (
                                SELECT MAX(
                                    CASE
                                        WHEN v2.sale_price > 0 THEN (v2.regular_price - v2.sale_price)
                                        ELSE 0
                                    END
                                )
                                FROM product_variations v2
                                WHERE v2.product_id = pg.grouped_product_id
                            )
                            WHEN pg_product.sale_price > 0 THEN (pg_product.regular_price - pg_product.sale_price)
                            ELSE 0
                        END
                    )
                    FROM product_groupeds pg
                    INNER JOIN products pg_product ON pg.grouped_product_id = pg_product.id
                    WHERE pg.product_id = products.id
                )
                -- For products with variations (but not grouped)
                WHEN (
                    SELECT MAX(
                        CASE
                            WHEN v.sale_price > 0 THEN (v.regular_price - v.sale_price)
                            ELSE 0
                        END
                    )
                    FROM product_variations v
                    WHERE v.product_id = products.id
                ) IS NOT NULL THEN (
                    SELECT MAX(
                        CASE
                            WHEN v.sale_price > 0 THEN (v.regular_price - v.sale_price)
                            ELSE 0
                        END
                    )
                    FROM product_variations v
                    WHERE v.product_id = products.id
                )
                -- For simple products
                WHEN sale_price > 0 THEN (regular_price - sale_price)
                ELSE 0
            END
        ";

        if ($sortBy == 'best_seller') {
            $products->withSum(['orderItems as total_sold_quantity' => function ($query) {
                $query->whereHas('order', function ($q) {
                    $q->delivered();
                });
            }], 'quantity')
                ->orderByDesc('total_sold_quantity');
        }

        if ($sortBy == 'new_release') {
            $products->orderBy('id', 'desc');
        }

        if ($sortBy == 'top_rated') {
            $products->orderByDesc('reviews_avg_rating')
                ->orderBy('id', 'desc');
        }

        if ($sortBy == 'low_to_high') {
            $products->orderByRaw("{$priceExpr} ASC");
        }

        if ($sortBy == 'high_to_low') {
            $products->orderByRaw("{$priceExpr} DESC");
        }

        if ($sortBy == 'discount_low_to_high') {
            $products->orderByRaw("{$discountExpr} ASC");
        }

        if ($sortBy == 'discount_high_to_low') {
            $products->orderByRaw("{$discountExpr} DESC");
        }

        return $products;
    }

    private function getMinMaxPrice($products)
    {
        $maxPrice    = 0;
        $minPriceOne = 0;
        $minPriceTwo = 0;

        // Clone main query for safety
        $productQuery = clone $products;

        // Calculate base product prices
        $maxPrice    = (clone $productQuery)->max('regular_price');
        $minPriceOne = (clone $productQuery)->min('regular_price');
        $minPriceTwo = (clone $productQuery)->where('sale_price', '>', 0)->min('sale_price');


        // Handle variants if relationship exists
        $variantMax = 0;
        $variantMinOne = 0;
        $variantMinTwo = 0;


        foreach ((clone $productQuery)->whereHas('variations')->get() as $product) {
            $variantRegularPrices = $product->variations->pluck('regular_price')->filter()->all();
            $variantSalePrices    = $product->variations->pluck('sale_price')->filter()->all();

            if (!empty($variantRegularPrices)) {
                $variantMax = max($variantMax, max($variantRegularPrices));
                $variantMinOne = $variantMinOne > 0
                    ? min($variantMinOne, min($variantRegularPrices))
                    : min($variantRegularPrices);
            }

            if (!empty($variantSalePrices)) {
                $minSale = min($variantSalePrices);
                $variantMinTwo = $variantMinTwo > 0 ? min($variantMinTwo, $minSale) : $minSale;
            }
        }

        // Merge variant & product prices
        $maxPrice = max($maxPrice, $variantMax);

        $minPriceOne = $minPriceOne > 0
            ? ($variantMinOne > 0 ? min($minPriceOne, $variantMinOne) : $minPriceOne)
            : $variantMinOne;

        $minPriceTwo = $minPriceTwo > 0
            ? ($variantMinTwo > 0 ? min($minPriceTwo, $variantMinTwo) : $minPriceTwo)
            : $variantMinTwo;

        // Final minimum price selection
        $minPrice = $minPriceTwo > 0 ? min($minPriceOne, $minPriceTwo) : $minPriceOne;

        // Handle invalid case
        if ($minPrice >= $maxPrice) {
            $minPrice = 0; // fallback
        }



        return [
            'min' => $minPrice,
            'max' => $maxPrice
        ];
    }

    public function products()
    {
        return $this->_products();
    }

    public function _products($categorySlug = null, $offer = [], $brandSlug = null)
    {
        $categorySlug = $categorySlug ?? request()->category;
        $category     = !is_array($categorySlug) && $categorySlug
            ? Category::active()->where('slug', $categorySlug)->firstOrFail()
            : null;
        $campaignId   = request()->campaign;

        $brand = $brandSlug ? Brand::active()->where('slug', $brandSlug)->firstOrFail() : null;

        $pageTitle   = $category ? $category->name . ' - Products' : 'Products';
        $pageTitle   = $brandSlug ? $brand->name . ' - Products' : 'Products';
        $sections    = Page::where('tempname', activeTemplate())->where('slug', 'products')->first();
        $seoContents = $sections->seo_content;
        $seoImage    = $seoContents?->image ? getImage(getFilePath('seo') . '/' . $seoContents?->image, getFileSize('seo')) : null;

        if ($brandSlug) {
            $seoContents = $brand->seo_content;
            $seoImage = $brand->logo ? getImage(getFilePath('brand') . '/' . $brand->logo) : null;
        }

        $offer = count($offer) ? $offer : request()->offer;

        if ($categorySlug) {
            if (is_array($categorySlug)) {
                $products = Product::whereHas('categories', function ($q) use ($categorySlug) {
                    $q->whereIn('slug', $categorySlug);
                })->active();
            } else {
                $category = Category::active()->where('slug', $categorySlug)->firstOrFail();
                $products = $category->products()->active();
            }
        } else {
            $products = Product::where('products.status', Status::ENABLE);
        }

        if (is_array($offer) && count($offer)) {
            $products = $products->where(function ($q) use ($offer) {
                $q->whereHas('offers', fn($sub) => $sub->whereIn('offers.id', $offer))
                    ->orWhereHas('categories.offers', fn($sub) => $sub->whereIn('offers.id', $offer));
            });
        }

        if ($campaignId) {
            $products = $products->whereHas('campaigns', function ($q) use ($campaignId) {
                $q->running()->where('campaigns.id', $campaignId);
            });
        }

        if ($brandSlug) {
            $products = $products->where('brand_id', $brand->id);
        }

        $products->with(['reviews', 'offers' => function ($q) {
            $q->running();
        }, 'media', 'variations.media', 'groupedProducts.groupedProduct'])->withAvg(['reviews' => function ($q) {
            $q->where('status', 1);
        }], 'rating');

        $productResult = $this->filterProducts($products);


        $products      = $productResult['products'];
        $minPrice      = $productResult['minPrice'];
        $maxPrice      = $productResult['maxPrice'];

        if (request()->ajax()) {
            $view     = view('Template::partials.products_data', compact('products'))->render();
            $paginationView = $products->hasPages() ? paginateLinks($products)->toHtml() : '';
            $notify[] = ['Products fetched'];


            return responseSuccess('products', $notify, [
                'view' => $view,
                'pagination_view' => $paginationView,
                'pagination' => [
                    'firstItem' => $products->firstItem(),
                    'lastItem'  => $products->lastItem(),
                    'total'     => $products->total(),
                ]
            ]);
        }

        $vehicleYears = Product::query()
            ->whereNotNull('vehicle_year')
            ->where('vehicle_year', '!=', '')
            ->distinct()
            ->orderBy('vehicle_year', 'desc')
            ->pluck('vehicle_year');

        $vehicleModels = Product::query()
            ->whereNotNull('vehicle_model')
            ->where('vehicle_model', '!=', '')
            ->distinct()
            ->orderBy('vehicle_model')
            ->pluck('vehicle_model');

        $vehicleEngines = Product::query()
            ->whereNotNull('vehicle_engine')
            ->where('vehicle_engine', '!=', '')
            ->distinct()
            ->orderBy('vehicle_engine')
            ->pluck('vehicle_engine');

        $vehicleEngineTypes = Product::query()
            ->whereNotNull('vehicle_engine_type')
            ->where('vehicle_engine_type', '!=', '')
            ->distinct()
            ->orderBy('vehicle_engine_type')
            ->pluck('vehicle_engine_type');

        $vehicleBrands = Brand::active()
            ->orderBy('name')
            ->pluck('name', 'id');

        $vehicleFilterOptions = [
            'years' => $vehicleYears,
            'brands' => $vehicleBrands,
            'models' => $vehicleModels,
            'engines' => $vehicleEngines,
            'engine_types' => $vehicleEngineTypes,
        ];

        return view('Template::products', compact('pageTitle', 'sections', 'seoContents', 'seoImage', 'products', 'category', 'offer', 'maxPrice', 'minPrice', 'vehicleFilterOptions'));
    }

    public function productDetails($slug)
    {
        $product = Product::active()
            ->where('slug', $slug)
            ->with('attributes', 'reviews', 'groupedProducts', 'groupedProducts.product', 'groupedProducts.product.variations', 'attributes.values', 'stockUnit', 'variations', 'variations.attributeValues', 'productUpSells', 'productCrossSells')
            ->firstOrFail();

        $pageTitle = $product->name;

        $selectedVariation = null;
        $variations        = collect([]);
        if ($product->isVariable()) {
            $variations = $product->variations;
            $attrIds    = [];
            foreach ($product->attributes as $attribute) {
                $preSelectedAttr = $attribute->values->where('is_pre_selected', 1)->first()?->id;
                if ($preSelectedAttr) {
                    array_push($attrIds, $preSelectedAttr);
                }
            }
            $selectedVariation = $variations->where('attribute_values', $attrIds)->first();
        }

        $relatedProducts = collect([]);

        if ($product->productUpSells->count() == 0) {
            $categoriesId = $product->categories->pluck('id')->toArray();

            $relatedProducts = Product::where('id', '!=', $product->id)
                ->whereHas('categories', function ($category) use ($categoriesId) {
                    $category->whereIn('categories.id', $categoriesId);
                })->latest()->limit(10)->get();
        }

        return view('Template::product_details', compact('product', 'pageTitle', 'variations', 'selectedVariation', 'relatedProducts'));
    }
}
