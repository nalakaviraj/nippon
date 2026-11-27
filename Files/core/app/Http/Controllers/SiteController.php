<?php

namespace App\Http\Controllers;

use App\Constants\Status;
use App\Ecommerce\Order\OrderManager;
use App\Models\AdminNotification;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Frontend;
use App\Models\Language;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\Subscriber;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Validator;

class SiteController extends Controller
{
    public function index()
    {
        $pageTitle   = 'Home';
        $sections    = Page::where('tempname', activeTemplate())->where('slug', '/')->first();
        $seoContents = $sections->seo_content;
        $seoImage    = $seoContents?->image ? getImage(getFilePath('seo') . '/' . $seoContents?->image, getFileSize('seo')) : null;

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

        return view('Template::home', compact('pageTitle', 'sections', 'seoContents', 'seoImage', 'vehicleFilterOptions'));
    }

    public function blogs()
    {
        $blogs     = Frontend::where('data_keys', 'blog.element')->where('tempname', activeTemplateName())->orderBy('id', 'desc')->paginate(getPaginate());
        $pageTitle = 'Blogs';
        $page      = Page::where('tempname', activeTemplate())->where('slug', 'blogs')->first();
        $sections  = $page?->secs;

        $seoContents = $page?->seo_content;
        $seoImage    = $seoContents?->image ? getImage(getFilePath('seo') . '/' . $seoContents?->image, getFileSize('seo')) : null;

        return view('Template::blog', compact('blogs', 'pageTitle', 'sections', 'seoContents', 'seoImage'));
    }

    public function blogDetails($slug)
    {
        $blog        = Frontend::where('slug', $slug)->where('data_keys', 'blog.element')->firstOrFail();
        $recentBlogs = Frontend::where('id', '!=', $blog->id)->where('tempname', activeTemplateName())->where('data_keys', 'blog.element')->latest()->limit(5)->get();
        $pageTitle   = "Blog Details";
        $seoContents = $blog->seo_content;
        $seoImage    = $seoContents?->image ? frontendImage('blog', $seoContents?->image, getFileSize('seo'), true) : null;
        return view('Template::blog_details', compact('blog', 'pageTitle', 'seoContents', 'seoImage', 'recentBlogs'));
    }


    public function pages($slug)
    {
        $page        = Page::where('tempname', activeTemplate())->where('slug', $slug)->firstOrFail();
        $pageTitle   = $page->name;
        $sections    = $page->secs;
        $seoContents = $page->seo_content;
        $seoImage    = $seoContents?->image ? getImage(getFilePath('seo') . '/' . $seoContents?->image, getFileSize('seo')) : null;
        return view('Template::pages', compact('pageTitle', 'sections', 'seoContents', 'seoImage'));
    }

    public function contact()
    {
        $pageTitle   = "Contact Us";
        $user        = auth()->user();
        $sections    = Page::where('tempname', activeTemplate())->where('slug', 'contact')->first();
        $seoContents = $sections->seo_content;
        $seoImage = $seoContents?->image ? getImage(getFilePath('seo') . '/' . $seoContents?->image, getFileSize('seo')) : null;
        return view('Template::contact', compact('pageTitle', 'user', 'sections', 'seoContents', 'seoImage'));
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required',
            'email'   => 'required',
            'subject' => 'required|string|max:255',
            'message' => 'required',
        ]);

        $request->session()->regenerateToken();

        if (!verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];
            return back()->withNotify($notify);
        }

        $random = getNumber();

        $ticket           = new SupportTicket();
        $ticket->user_id  = auth()->id() ?? 0;
        $ticket->name     = $request->name;
        $ticket->email    = $request->email;
        $ticket->priority = Status::PRIORITY_MEDIUM;

        $ticket->ticket     = $random;
        $ticket->subject    = $request->subject;
        $ticket->last_reply = Carbon::now();
        $ticket->status     = Status::TICKET_OPEN;
        $ticket->save();

        $adminNotification            = new AdminNotification();
        $adminNotification->user_id   = auth()->user() ? auth()->user()->id : 0;
        $adminNotification->title     = 'A new contact message has been submitted';
        $adminNotification->click_url = urlPath('admin.ticket.view', $ticket->id);
        $adminNotification->save();

        $message                    = new SupportMessage();
        $message->support_ticket_id = $ticket->id;
        $message->message           = $request->message;
        $message->save();

        $notify[] = ['success', 'Ticket created successfully!'];

        return to_route('ticket.view', [$ticket->ticket])->withNotify($notify);
    }

    public function allCategory()
    {
        $pageTitle = 'All Category';
        $categories = Category::active()->where('parent_id', null)->with('subcategories', function ($query) {
            $query->active();
        })->get();
        return view('Template::all_category', compact('pageTitle', 'categories'));
    }

    public function allDeals()
    {
        $pageTitle = 'All Deals';
        return view('Template::all_deals', compact('pageTitle'));
    }

    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:subscribers,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code'    => 200,
                'status'  => 'error',
                'message' => $validator->errors()->all(),
            ]);
        }

        $subscribe        = new Subscriber();
        $subscribe->email = $request->email;
        $subscribe->save();

        $notify = 'Thank you, we will notice you our latest news';

        return response()->json([
            'code'    => 200,
            'status'  => 'success',
            'message' => $notify,
        ]);
    }

    public function policyPages($slug)
    {
        $policy = Frontend::where('tempname', activeTemplateName())->where('slug', $slug)->where('data_keys', 'policy_pages.element')->firstOrFail();
        $pageTitle   = $policy->data_values->title;
        $seoContents = $policy->seo_content;
        $seoImage    = $seoContents?->image ? frontendImage('policy_pages', $seoContents?->image, getFileSize('seo'), true) : null;
        return view('Template::policy', compact('policy', 'pageTitle', 'seoContents', 'seoImage'));
    }

    public function changeLanguage($lang = null)
    {
        $language = Language::where('code', $lang)->first();
        if (!$language) {
            $lang = 'en';
        }

        session()->put('lang', $lang);
        return back();
    }

    public function cookieAccept()
    {
        Cookie::queue('gdpr_cookie', gs('site_name'), 43200);
    }

    public function cookiePolicy()
    {
        $cookieContent = Frontend::where('data_keys', 'cookie.data')->first();
        abort_if($cookieContent->data_values->status != Status::ENABLE, 404);
        $pageTitle = 'Cookie Policy';
        $cookie    = Frontend::where('data_keys', 'cookie.data')->first();
        return view('Template::cookie', compact('pageTitle', 'cookie'));
    }

    public function placeholderImage($size = null)
    {
        $imgWidth  = explode('x', $size)[0];
        $imgHeight = explode('x', $size)[1];
        $text      = $imgWidth . '×' . $imgHeight;
        $fontFile  = realpath('assets/font/solaimanLipi_bold.ttf');
        $fontSize  = round(($imgWidth - 50) / 8);
        if ($fontSize <= 9) {
            $fontSize = 9;
        }
        if ($imgHeight < 100 && $fontSize > 30) {
            $fontSize = 30;
        }

        $image     = imagecreatetruecolor($imgWidth, $imgHeight);
        $colorFill = imagecolorallocate($image, 100, 100, 100);
        $bgFill    = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $bgFill);
        $textBox    = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth  = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        $textX      = ($imgWidth - $textWidth) / 2;
        $textY      = ($imgHeight + $textHeight) / 2;
        header('Content-Type: image/jpeg');
        imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);
        imagejpeg($image);
        imagedestroy($image);
    }

    public function maintenance()
    {
        $pageTitle = 'Maintenance Mode';
        if (gs('maintenance_mode') == Status::DISABLE) {
            return to_route('home');
        }
        $maintenance = Frontend::where('data_keys', 'maintenance.data')->first();
        return view('Template::maintenance', compact('pageTitle', 'maintenance'));
    }

    public function orderDetails($orderNumber)
    {
        $orderNumber = shortDecrypt($orderNumber);
        $order       = Order::where('order_number', $orderNumber)->firstOrFail();
        $pageTitle   = 'Order Details - ' . $order->order_number;
        $layout      = 'frontend';

        return view('Template::user.order.details', compact('order', 'pageTitle', 'layout'));
    }

    public function trackOrder(OrderManager $orderManager, $orderNumber = null)
    {
        $pageTitle = 'Track Order';

        if ($orderNumber && request()->ajax()) {
            try {
                return $orderManager->track($orderNumber);
            } catch (\Exception $e) {
                return responseError('error', [[$e->getMessage()]]);
            }
        }

        return view('Template::track_order', compact('pageTitle'));
    }

    public function orderConfirmation($orderNumber)
    {
        $orderNumber = shortDecrypt($orderNumber);
        $order       = Order::where('order_number', $orderNumber)->firstOrFail();

        $pageTitle = 'Order Confirmation - ' . $order->order_number;

        return view('Template::order_confirmation', compact('pageTitle', 'order'));
    }

    public function print($orderNumber)
    {
        $pageTitle = 'Order Invoice';

        $orderNumber = shortDecrypt($orderNumber);

        if (auth()->check()) {
            $order       = auth()->user()->orders()->where('order_number', $orderNumber)->firstOrFail();
        } else {
            $order = Order::where('order_number', $orderNumber)->where('user_id', 0)->firstOrFail();
        }

        $pdf = Pdf::loadView('prints.invoice', compact('order', 'pageTitle'));

        return $pdf->stream('invoice-' . $order->order_number . '.pdf');
    }
}
