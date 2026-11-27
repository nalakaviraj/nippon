<?php

use App\Constants\Status;
use App\Lib\GoogleAuthenticator;
use App\Lib\AiGenerator;
use App\Models\Extension;
use App\Models\Frontend;
use App\Models\GeneralSetting;
use Carbon\Carbon;
use App\Lib\Captcha;
use App\Lib\ClientInfo;
use App\Lib\CurlRequest;
use App\Lib\FileManager;
use App\Models\Language;
use App\Models\Wishlist;
use App\Notify\Notify;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Laramin\Utility\VugiChugi;

function systemDetails()
{
    $system['name'] = 'sparecom';
    $system['version'] = '1.0';
    $system['build_version'] = '5.1.19';
    return $system;
}

function slug($string)
{
    return Str::slug($string);
}

function verificationCode($length)
{
    if ($length == 0)
        return 0;
    $min = pow(10, $length - 1);
    $max = (int) ($min - 1) . '9';
    return random_int($min, $max);
}

function getNumber($length = 8)
{
    $characters = '1234567890';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}


function activeTemplate($asset = false)
{
    $template = session('template') ?? gs('active_template');
    if ($asset)
        return 'assets/templates/' . $template . '/';
    return 'templates.' . $template . '.';
}

function activeTemplateName()
{
    $template = session('template') ?? gs('active_template');
    return $template;
}

function siteLogo($type = null)
{
    $name = $type ? "/logo_$type.png" : '/logo.png';
    return getImage(getFilePath('logoIcon') . $name);
}
function siteFavicon()
{
    return getImage(getFilePath('logoIcon') . '/favicon.png');
}

function loadReCaptcha()
{
    return Captcha::reCaptcha();
}

function loadCustomCaptcha($width = '100%', $height = 46, $bgColor = '#003')
{
    return Captcha::customCaptcha($width, $height, $bgColor);
}

function verifyCaptcha()
{
    return Captcha::verify();
}

function loadExtension($key)
{
    $extension = Extension::where('act', $key)->where('status', Status::ENABLE)->first();
    return $extension ? $extension->generateScript() : '';
}

function getTrx($length = 12)
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ123456789';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function getAmount($amount, $length = 2)
{
    $amount = round($amount ?? 0, $length);
    return $amount + 0;
}

function showAmount($amount, $decimal = 2, $separate = true, $exceptZeros = false, $currencyFormat = true)
{
    $separator = '';
    if ($separate) {
        $separator = ',';
    }
    $printAmount = number_format($amount, $decimal, '.', $separator);
    if ($exceptZeros) {
        $exp = explode('.', $printAmount);
        if ($exp[1] * 1 == 0) {
            $printAmount = $exp[0];
        } else {
            $printAmount = rtrim($printAmount, '0');
        }
    }
    if ($currencyFormat) {
        if (gs('currency_format') == Status::CUR_BOTH) {
            return gs('cur_sym') . $printAmount . ' ' . __(gs('cur_text'));
        } elseif (gs('currency_format') == Status::CUR_TEXT) {
            return $printAmount . ' ' . __(gs('cur_text'));
        } else {
            return gs('cur_sym') . $printAmount;
        }
    }
    return $printAmount;
}


function removeElement($array, $value)
{
    return array_diff($array, (is_array($value) ? $value : array($value)));
}

function cryptoQR($wallet)
{
    return "https://api.qrserver.com/v1/create-qr-code/?data=$wallet&size=300x300&ecc=m";
}

function keyToTitle($text)
{
    return ucfirst(preg_replace("/[^A-Za-z0-9 ]/", ' ', $text));
}


function titleToKey($text)
{
    return strtolower(str_replace(' ', '_', $text));
}


function strLimit($title = null, $length = 10)
{
    return Str::limit($title, $length);
}


function getIpInfo()
{
    $ipInfo = ClientInfo::ipInfo();
    return $ipInfo;
}


function osBrowser()
{
    $osBrowser = ClientInfo::osBrowser();
    return $osBrowser;
}


function getTemplates()
{
    $param['purchasecode'] = env("PURCHASECODE");
    $requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
    $param['website'] = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '' . $requestUri . ' - ' . env("APP_URL");
    $url = VugiChugi::gttmp() . systemDetails()['name'];
    $response = CurlRequest::curlPostContent($url, $param);
    if ($response) {
        return $response;
    } else {
        return null;
    }
}


function getPageSections($arr = false)
{
    $jsonUrl = resource_path('views/') . str_replace('.', '/', activeTemplate()) . 'sections.json';
    $sections = json_decode(file_get_contents($jsonUrl));
    if ($arr) {
        $sections = json_decode(file_get_contents($jsonUrl), true);
        ksort($sections);
    }
    return $sections;
}


function getImage($image, $size = null, $avatar = false)
{
    $clean = '';
    if (file_exists($image) && is_file($image)) {
        return asset($image) . $clean;
    }

    if ($avatar) {
        return asset('assets/images/avatar.png');
    }

    if ($size) {
        return route('placeholder.image', $size);
    }

    return asset('assets/images/default.png');
}

function generateWithAi(array $params): array
{
    return AiGenerator::generate($params);
}

function generateWithDefaultAi(string $systemPrompt, string $prompt, array $options = []): array
{
    return AiGenerator::generateDefault($systemPrompt, $prompt, $options);
}


function notify($user, $templateName, $shortCodes = null, $sendVia = null, $createLog = true, $pushImage = null)
{
    $globalShortCodes = [
        'site_name' => gs('site_name'),
        'site_currency' => gs('cur_text'),
        'currency_symbol' => gs('cur_sym'),
    ];

    if (gettype($user) == 'array') {
        $user = (object) $user;
    }

    $shortCodes = array_merge($shortCodes ?? [], $globalShortCodes);

    $notify = new Notify($sendVia);
    $notify->templateName = $templateName;
    $notify->shortCodes = $shortCodes;
    $notify->user = $user;
    $notify->createLog = $createLog;
    $notify->pushImage = $pushImage;
    $notify->userColumn = isset($user->id) ? $user->getForeignKey() : 'user_id';
    $notify->send();
}

function getPaginate($paginate = null)
{
    if (!$paginate) {
        $paginate = gs('paginate_number');
    }
    return $paginate;
}

function paginateLinks($data, $view = null)
{
    return $data->appends(request()->all())->links($view);
}


function menuActive($routeName, $type = null, $param = null)
{
    if ($type == 3)
        $class = 'side-menu--open';
    elseif ($type == 2)
        $class = 'sidebar-submenu__open';
    else
        $class = 'active';

    if (is_array($routeName)) {
        foreach ($routeName as $key => $value) {
            if (request()->routeIs($value))
                return $class;
        }
    } elseif (request()->routeIs($routeName)) {
        $routeParam = array_values(isset(request()->route()->parameters) ? request()->route()->parameters : []);
        $firstParam = $routeParam[0] ?? null;
        if (is_string($firstParam) && is_string($param) && strcasecmp($firstParam, $param) === 0) {
            return $class;
        }
        return $class;
    }
}


function fileUploader($file, $location, $size = null, $old = null, $thumb = null, $filename = null)
{
    $fileManager = new FileManager($file);
    $fileManager->path = $location;
    $fileManager->size = $size;
    $fileManager->old = $old;
    $fileManager->thumb = $thumb;
    $fileManager->filename = $filename;
    $fileManager->upload();
    return $fileManager->filename;
}

function fileManager()
{
    return new FileManager();
}

function getFilePath($key)
{
    return fileManager()->$key()->path;
}

function getFileSize($key)
{
    return fileManager()->$key()->size;
}

function getFileExt($key)
{
    return fileManager()->$key()->extensions;
}

function diffForHumans($date)
{
    $lang = session()->get('lang');
    if (!$lang) {
        $lang = getDefaultLang();
    }

    Carbon::setlocale($lang);
    return Carbon::parse($date)->diffForHumans();
}


function showDateTime($date, $format = 'Y-m-d h:i A')
{
    if (!$date) {
        return '-';
    }
    $lang = session()->get('lang');
    if (!$lang) {
        $lang = getDefaultLang();
    }

    Carbon::setlocale($lang);
    return Carbon::parse($date)->translatedFormat($format);
}

function getDefaultLang()
{
    return Language::where('is_default', Status::YES)->first()->code ?? 'en';
}


function getContent($dataKeys, $singleQuery = false, $limit = null, $orderById = false)
{

    $templateName = activeTemplateName();
    if ($singleQuery) {
        $content = Frontend::where('tempname', $templateName)->where('data_keys', $dataKeys)->orderBy('id', 'desc')->first();
    } else {
        $article = Frontend::where('tempname', $templateName);
        $article->when($limit != null, function ($q) use ($limit) {
            return $q->limit($limit);
        });
        if ($orderById) {
            $content = $article->where('data_keys', $dataKeys)->orderBy('id')->get();
        } else {
            $content = $article->where('data_keys', $dataKeys)->orderBy('id', 'desc')->get();
        }
    }
    return $content;
}

function verifyG2fa($user, $code, $secret = null)
{
    $authenticator = new GoogleAuthenticator();
    if (!$secret) {
        $secret = $user->tsc;
    }
    $oneCode = $authenticator->getCode($secret);
    $userCode = $code;
    if ($oneCode == $userCode) {
        $user->tv = Status::YES;
        $user->save();
        return true;
    } else {
        return false;
    }
}


function urlPath($routeName, $routeParam = null)
{
    if ($routeParam == null) {
        $url = route($routeName);
    } else {
        $url = route($routeName, $routeParam);
    }
    $basePath = route('home');
    $path = str_replace($basePath, '', $url);
    return $path;
}


function showMobileNumber($number)
{
    $length = strlen($number);
    return substr_replace($number, '***', 2, $length - 4);
}

function showEmailAddress($email)
{
    $endPosition = strpos($email, '@') - 1;
    return substr_replace($email, '***', 1, $endPosition);
}


function getRealIP()
{
    $ip = $_SERVER["REMOTE_ADDR"];
    //Deep detect ip
    if (filter_var(isset($_SERVER['HTTP_FORWARDED']) ? $_SERVER['HTTP_FORWARDED'] : '', FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED'];
    }
    if (filter_var(isset($_SERVER['HTTP_FORWARDED_FOR']) ? $_SERVER['HTTP_FORWARDED_FOR'] : '', FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED_FOR'];
    }
    if (filter_var(isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '', FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    if (filter_var(isset($_SERVER['HTTP_CLIENT_IP']) ? $_SERVER['HTTP_CLIENT_IP'] : '', FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    if (filter_var(isset($_SERVER['HTTP_X_REAL_IP']) ? $_SERVER['HTTP_X_REAL_IP'] : '', FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_REAL_IP'];
    }
    if (filter_var(isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : '', FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    if ($ip == '::1') {
        $ip = '127.0.0.1';
    }

    return $ip;
}


function appendQuery($key, $value)
{
    return request()->fullUrlWithQuery([$key => $value]);
}

function dateSort($a, $b)
{
    return strtotime($a) - strtotime($b);
}

function dateSorting($arr)
{
    usort($arr, "dateSort");
    return $arr;
}

function gs($key = null)
{
    $general = Cache::get('GeneralSetting');
    if (!$general) {
        $general = GeneralSetting::first();
        Cache::put('GeneralSetting', $general);
    }
    if ($key) return isset($general->$key) ? $general->$key : null;
    return $general;
}
function isImage($string)
{
    $allowedExtensions = array('jpg', 'jpeg', 'png', 'gif');
    $fileExtension = pathinfo($string, PATHINFO_EXTENSION);
    if (in_array($fileExtension, $allowedExtensions)) {
        return true;
    } else {
        return false;
    }
}

function isHtml($string)
{
    if (preg_match('/<.*?>/', $string)) {
        return true;
    } else {
        return false;
    }
}


function convertToReadableSize($size)
{
    preg_match('/^(\d+)([KMG])$/', $size, $matches);
    $size = (int) $matches[1];
    $unit = $matches[2];

    if ($unit == 'G') {
        return $size . 'GB';
    }

    if ($unit == 'M') {
        return $size . 'MB';
    }

    if ($unit == 'K') {
        return $size . 'KB';
    }

    return $size . $unit;
}


function frontendImage($sectionName, $image, $size = null, $seo = false)
{
    if ($seo) {
        return getImage('assets/images/frontend/' . $sectionName . '/seo/' . $image, $size);
    }
    return getImage('assets/images/frontend/' . $sectionName . '/' . $image, $size);
}


function buildResponse($remark, $status, $notify, $data = null)
{
    $response = [
        'remark' => $remark,
        'status' => $status,
    ];

    $message = [];

    if ($notify instanceof \Illuminate\Support\MessageBag) {
        $message['error'] = collect($notify)->map(function ($item) {
            return $item[0];
        })->values()->toArray();
    } else {
        $message = [
            $status => collect($notify)->map(function ($item) {
                if (is_string($item)) {
                    return $item;
                }

                if (count($item) > 1) {
                    return $item[1];
                }

                return $item[0];
            })->toArray()
        ];
    }


    $response['message'] = $message;

    if ($data) {
        $response['data'] = $data;
    }

    return response()->json($response);
}

function responseSuccess($remark, $notify, $data = null)
{
    return buildResponse($remark, 'success', $notify, $data);
}

function responseError($remark, $notify, $data = null)
{
    return buildResponse($remark, 'error', $notify, $data);
}

if (!function_exists('renderCategories')) {
    function renderCategories($categories, $form = '', $depth = 0, $productCategories = [])
    {
        if ($depth >= 10 || blank($categories))
            return;

        echo '<div class="parent">';
        foreach ($categories as $category) {
            $checked = in_array($category->id, $productCategories) ? 'checked' : '';

            echo '<div class="child ms-3">';
            echo '  <div class="form-check">';
            echo '      <label class="form-check-label">';
            echo '          <input ' . $checked . ' type="checkbox" class="form-check-input" name="category_id[]" id="category-' . $category->id . '" value="' . $category->id . '"' . ($form ? ' form="' . $form . '"' : '') . '>';
            echo '          <span>' . e($category->name) . '</span>';
            echo '      </label>';
            echo '  </div>';

            if ($category->allSubcategories->isNotEmpty()) {
                renderCategories($category->allSubcategories, $form, $depth + 1, $productCategories);
            }

            echo '</div>';
        }
        echo '</div>';
    }
}

function backToTab($defaultTab, $notify)
{
    $theTabName = request()?->redirect_tab ?? $defaultTab;
    return redirect()->to(url()->previous() . $theTabName)->withNotify($notify);
}

function getImageSrc($fileInfoKey, $imageName = '', bool $hasSize = false)
{
    return getImage(getFilePath($fileInfoKey) . '/' . $imageName, $hasSize ? getFileSize($fileInfoKey) : null);
}

function inWishlist($productId)
{
    $sessionId = session()->getId();
    $userId    = auth()->id() ?? 0;
    $wishlist  = \App\Models\Wishlist::where('product_id', $productId);
    $userId ? $wishlist->where('user_id', $userId) : $wishlist->where('session_id', $sessionId);
    return $wishlist->exists();
}

function rating($rating)
{
    $star = '';
    for ($i = 0; $i < 5; $i++) {
        if ($rating > $i && $rating < ($i + 1)) {
            $star .= '<i class="las la-star-half-alt"></i>';
        } else if ($rating > $i) {
            $star .= '<i class="las la-star"></i>';
        } else {
            $star .= '<i class="lar la-star"></i>';
        }
    }

    return $star;
}

function displayRating($averageRating, $class = 'rating-list__item')
{
    $averageRating = $averageRating > 5 ? 5 : $averageRating;
    $precisionThreshold1 = 0.25;
    $precisionThreshold2 = 0.75;
    $starCount = 5;

    $precision = round($averageRating, 2) - intval($averageRating);
    $output = '';

    if ($precision > $precisionThreshold1) {
        $averageRating = intval($averageRating) + 0.5;
    }

    if ($precision > $precisionThreshold2) {
        $averageRating = intval($averageRating) + 1;
    }

    for ($i = 0; $i < intval($averageRating); $i++) {
        $output .= ' <li class="' . $class . '"><i class="las la-star"></i></li>';
    }

    if ($averageRating - intval($averageRating) == 0.5) {
        $i++;
        $output .= '<li class="' . $class . '"><i class="las la-star-half-alt"></i></li>';
    }

    for ($k = 0; $k < $starCount - $i; $k++) {
        $output .= '<li class="' . $class . '"><i class="lar la-star"></i></li>';
    }

    return $output;
}

function displayFormattedRating($active = 0)
{
    $i = 0;
    $html = '';

    for (; $i < $active; $i++) {
        $html .= '<li class="rating-list__item"><i class="fas fa-star"></i></li>';
    }

    $after = 5 - $i;

    if ($after > 0) {
        for ($k = 0; $k < $after; $k++) {
            $html .= '<li class="rating-list__item"><i class="far fa-star"></i></li>';
        }
    }

    return $html;
}

function getWishlists()
{
    $sessionId = session()->getId();
    $userId    = auth()->id() ?? 0;
    $wishlists = $userId ? Wishlist::where('user_id', $userId) : Wishlist::where('session_id', $sessionId);
    return $wishlists;
}

function getCartItemsCount()
{
    return app('ecommerce.engine')->cartManager->itemsCount();
}

function getCartItems()
{
    return app('ecommerce.engine')->cartManager->getItems();
}

function getCartSummary()
{
    return app('ecommerce.engine')->cartManager->getCartSummary();
}

function base64UrlEncode(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64UrlDecode(string $data): string|false
{
    $remainder = strlen($data) % 4;
    if ($remainder) {
        $data .= str_repeat('=', 4 - $remainder);
    }
    return base64_decode(strtr($data, '-_', '+/'), true);
}

function shortEncrypt(string $data, string $key = 'ecommerceSSecret'): string
{
    $iv = substr(hash('sha256', $key), 0, 16);
    $encrypted = openssl_encrypt($data, 'AES-128-CTR', $key, OPENSSL_RAW_DATA, $iv);

    if ($encrypted === false) {
        throw new RuntimeException('Encryption failed');
    }

    $hmac = hash_hmac('sha256', $encrypted, $key, true); // 32 bytes binary
    return base64UrlEncode($hmac . $encrypted);
}

function shortDecrypt(string $data, string $key = 'ecommerceSSecret'): string
{
    $decoded = base64UrlDecode($data);
    if ($decoded === false || strlen($decoded) < 33) {
        return 'INVALID';
    }

    $hmac = substr($decoded, 0, 32);          // first 32 bytes
    $encrypted = substr($decoded, 32);        // rest is ciphertext

    $calculatedHmac = hash_hmac('sha256', $encrypted, $key, true);
    if (!hash_equals($hmac, $calculatedHmac)) {
        return 'INVALID';
    }

    $iv = substr(hash('sha256', $key), 0, 16);
    $decrypted = openssl_decrypt($encrypted, 'AES-128-CTR', $key, OPENSSL_RAW_DATA, $iv);

    return $decrypted !== false ? $decrypted : 'INVALID';
}

function highLightedString($string, array $lightPositions = [], $highlightClass = '')
{
    $words = preg_split('/(\s+)/u', $string, -1, PREG_SPLIT_DELIM_CAPTURE);

    $wordIndex = 0; // count actual words (not spaces)

    foreach ($words as $i => $part) {
        if (trim($part) === '') {
            continue; // skip spaces
        }

        $wordIndex++;

        if (in_array($wordIndex, $lightPositions)) {
            $words[$i] = '<span class="' . $highlightClass . '">' . htmlspecialchars($part) . '</span>';
        } else {
            $words[$i] = htmlspecialchars($part);
        }
    }

    return implode('', $words);
}
