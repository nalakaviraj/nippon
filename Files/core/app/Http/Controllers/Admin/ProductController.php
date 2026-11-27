<?php

namespace App\Http\Controllers\Admin;

use App\Ecommerce\Engine;
use App\Http\Controllers\Controller;
use App\Lib\AiGenerator;
use App\Lib\RequiredConfig;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    private function data($pageTitle = 'Products', $scope = null)
    {
        $products = Product::select('products.*', 'stock_units.name as stock_unit_name')
            ->leftJoin('stock_units', 'stock_units.id', '=', 'products.stock_unit_id')
            ->with(['categories', 'offers', 'media', 'groupedProducts.groupedProduct', 'variations.attributeValues', 'variations.media'])
            ->searchable(['products.name', 'categories:name', 'products.product_type']);

        if ($scope == 'topSelling') {
            $products = Product::topSelling(getPaginate(), true);
        } else {
            if ($scope) $products = $products->$scope();

            $products = $products->latest()->paginate(getPaginate());
        }

        return view('admin.product.list', compact('pageTitle', 'products'));
    }

    public function index()
    {
        return $this->data();
    }

    public function topSelling()
    {
        return $this->data('Top Selling', 'topSelling');
    }

    public function active()
    {
        return $this->data('Simple Products', 'active');
    }

    public function simple()
    {
        return $this->data('Simple Products', 'simple');
    }

    public function variable()
    {
        return $this->data('Variable Products', 'variable');
    }

    public function external()
    {
        return $this->data('External Products', 'external');
    }

    public function grouped()
    {
        return $this->data('Grouped Products', 'grouped');
    }

    public function create(Request $request)
    {
        $type = $request->type;
        $pageTitle = 'Create Product';
        $engine = new Engine();
        $engine->type = $type;
        $productTypes = $engine->productTypes;

        if (!$type) {
            return view('admin.product.create_type', compact('pageTitle', 'productTypes'));
        }

        abort_if(!array_key_exists($type, $productTypes), 404);

        $productForms = $engine->generateCreateForm();

        return view('admin.product.form', compact('pageTitle', 'productTypes', 'type', 'productForms'));
    }

    public function store(Request $request, $id = null)
    {
        $type = $request->type ?? 'simple';
        $engine = new Engine();
        $engine->type = $type;

        $store = $engine->storeProduct($id);

        if ($store->errors) {
            if ($request->ajax()) {
                return responseError('validation_error', $store->errors->all());
            }

            throw ValidationException::withMessages(['error' => $store->errors->all()]);
        }

        $redirect_tab = $request->redirect_tab ?? 'v-pills-basic';

        RequiredConfig::configured('product');

        if ($request->ajax()) {
            $notify[] = ['Product saved successfully'];
            return responseSuccess('product_saved', $notify, [
                'redirect_url' => route('admin.product.list')
            ]);
        } else {
            return redirect()->to(url()->previous() . $redirect_tab);
        }
    }

    public function search()
    {
        $products = Product::where('product_type', '!=', 'grouped')->searchable(['name'])->select('id', 'name')->limit(10)->get();

        return response()->json([
            'items' => $products->map(function ($product) {
                return [
                    'id' => $product->id,
                    'text' => $product->name,
                ];
            }),
        ]);
    }

    public function edit($id)
    {
        $pageTitle = 'Update Product';
        $product = Product::findOrFail($id);

        $type = $product->product_type ?? 'simple';
        $engine = new Engine($product);
        $engine->type = $type;
        $productTypes = $engine->productTypes;

        if (!$type) {
            return view('admin.product.create_type', compact('pageTitle', 'productTypes'));
        }

        abort_if(!array_key_exists($type, $productTypes), 404);

        $productForms = $engine->generateCreateForm();

        return view('admin.product.form', compact('pageTitle', 'product', 'productTypes', 'type', 'productForms'));
    }

    public function status($id)
    {
        return Product::changeStatus($id);
    }

    public function aiGenerate(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:2000',
        ]);

        $prompt = trim((string) $request->prompt);
        if ($prompt === '') {
            return responseError('empty_prompt', [['Prompt is required']]);
        }

        $finalPrompt = "You are an ecommerce copywriter for a car parts store. " .
            "The product MUST be related to cars/vehicles/auto parts and the name should include a relevant part keyword " .
            "(e.g., brake, filter, headlight, suspension, sensor). " .
            "Generate a product name, a short description (1-2 sentences), and a full description (2-3 paragraphs). " .
            "The description MUST include a bullet list with 3-5 points, be relevant to the product name, and mention the product name in at least one bullet. " .
            "Return the description as HTML using <p> and <ul><li> bullets. " .
            "Output MUST be a single-line JSON object with keys in this exact order: name, short_description, description. " .
            "Do NOT include extra text, code fences, or newlines. " .
            "Avoid double quotes inside values; use single quotes if needed. " .
            "Ensure description is NOT empty and is clearly about car parts. " .
            "Return ONLY valid JSON.\n\n" .
            "User prompt: {$prompt}";

        $result = AiGenerator::generateDefault(
            'You are an ecommerce copywriter. Output JSON only.',
            $finalPrompt,
            [
                'temperature' => 0.7,
                'maxTokens'   => 900,
            ]
        );

        if (($result['code'] ?? '') === 'missing_api_key') {
            return responseError('missing_api_key', [[$result['message'] ?? 'API key is missing']]);
        }

        if (($result['status'] ?? 'error') !== 'success') {
            return responseError('ai_failed', [[$result['message'] ?? 'Failed to generate content']]);
        }

        $rawContent = (string) ($result['content'] ?? '');
        $parsed = $this->parseAiJson($rawContent);
        if (!$parsed) {
            $fallback = $this->extractFieldsFromText($rawContent);
            if ($fallback) {
                $parsed = $fallback;
            } else {
                return responseError('ai_parse_failed', [['AI response could not be parsed']]);
            }
        }

        $name = trim((string) ($parsed['name'] ?? ''));
        $shortDescription = trim((string) ($parsed['short_description'] ?? ''));
        $description = trim((string) ($parsed['description'] ?? ''));

        if ($name === '') {
            $name = 'Car Part Product';
        }

        if ($shortDescription === '') {
            $shortDescription = $name . ' for vehicles. Durable build and reliable fit for common car models.';
        }

        if ($description === '') {
            $description = '<p>' . $shortDescription . ' This part is designed for automotive use, helping maintain performance and safety. Check vehicle compatibility before purchase.</p>';
        }

        if (!preg_match('/<li>.*<\/li>/i', $description)) {
            $safeName = htmlspecialchars($name, ENT_QUOTES | ENT_HTML5);
            $description .= '<ul>' .
                '<li>Designed for reliable fitment and performance in common vehicles.</li>' .
                '<li>Built with durable materials to support long-term use.</li>' .
                '<li>Helps maintain safety and smooth operation of your car.</li>' .
                '<li>Recommended to verify compatibility with your model before install.</li>' .
                '<li>Ideal replacement choice for the ' . $safeName . ' category.</li>' .
                '</ul>';
        }

        $fields = [
            'name'             => $name,
            'short_description' => $shortDescription,
            'description'      => $description,
        ];

        $notify[] = ['Generated successfully'];
        return responseSuccess('ai_generated', $notify, [
            'fields' => $fields,
        ]);
    }


    private function parseAiJson(string $raw): ?array
    {
        $text = trim($raw);
        if ($text === '') {
            return null;
        }

        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
        $text = preg_replace('/^```(?:json)?\s*/i', '', $text);
        $text = preg_replace('/\s*```$/', '', $text);
        $text = $this->normalizeJsonString($text);

        $data = json_decode($text, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
            return $data;
        }

        $start = strpos($text, '{');
        $end = strrpos($text, '}');
        if ($start !== false && $end !== false && $end > $start) {
            $candidate = substr($text, $start, $end - $start + 1);
            $candidate = $this->normalizeJsonString($candidate);
            $data = json_decode($candidate, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
                return $data;
            }
        }

        return null;
    }

    private function normalizeJsonString(string $text): string
    {
        $out = '';
        $inString = false;
        $escape = false;
        $len = strlen($text);

        for ($i = 0; $i < $len; $i++) {
            $ch = $text[$i];

            if ($escape) {
                $out .= $ch;
                $escape = false;
                continue;
            }

            if ($ch === '\\') {
                $out .= $ch;
                if ($inString) {
                    $escape = true;
                }
                continue;
            }

            if ($ch === '"') {
                $inString = !$inString;
                $out .= $ch;
                continue;
            }

            if ($inString) {
                if ($ch === "\n") {
                    $out .= '\\n';
                    continue;
                }
                if ($ch === "\r") {
                    $out .= '\\n';
                    continue;
                }
                if ($ch === "\t") {
                    $out .= '\\t';
                    continue;
                }
            }

            $out .= $ch;
        }

        return $out;
    }

    private function extractFieldsFromText(string $raw): ?array
    {
        $text = trim($raw);
        if ($text === '') {
            return null;
        }

        $jsonLike = $this->extractFieldsFromJsonLike($text);
        if ($jsonLike) {
            return $jsonLike;
        }

        $text = strip_tags($text);
        $text = str_replace(["\r\n", "\r"], "\n", $text);

        $patterns = [
            'name' => '/(?:^|\n)\s*(?:name|product name)\s*[:\-]\s*(.+)$/i',
            'short_description' => '/(?:^|\n)\s*(?:short description|short)\s*[:\-]\s*(.+)$/i',
            'description' => '/(?:^|\n)\s*(?:description|details)\s*[:\-]\s*([\s\S]+)$/i',
        ];

        $name = '';
        $short = '';
        $desc = '';

        if (preg_match($patterns['name'], $text, $m)) {
            $name = trim($m[1]);
        }
        if (preg_match($patterns['short_description'], $text, $m)) {
            $short = trim($m[1]);
        }
        if (preg_match($patterns['description'], $text, $m)) {
            $desc = trim($m[1]);
        }

        if ($name === '' && $short === '' && $desc === '') {
            return null;
        }

        return [
            'name' => $name,
            'short_description' => $short,
            'description' => $desc,
        ];
    }

    private function extractFieldsFromJsonLike(string $text): ?array
    {
        $fields = [];
        foreach (['name', 'short_description', 'description'] as $key) {
            $pattern = '/(?:^|[,{]\s*)["\']?' . preg_quote($key, '/') . '["\']?\s*:\s*(["\'])([\s\S]*?)\\1\s*(?=,|\\}|$)/i';
            if (preg_match($pattern, $text, $m)) {
                $fields[$key] = $this->normalizeAiValue($m[2]);
            }
        }

        if (empty($fields)) {
            return null;
        }

        return [
            'name' => $fields['name'] ?? '',
            'short_description' => $fields['short_description'] ?? '',
            'description' => $fields['description'] ?? '',
        ];
    }

    private function normalizeAiValue(string $value): string
    {
        $value = trim($value);
        $value = str_replace(['\\r\\n', '\\r', '\\n'], "\n", $value);
        $value = str_replace(['\\t'], "\t", $value);
        return stripcslashes($value);
    }
}
