<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Ecommerce\Order\OrderManager;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ManageOrderController extends Controller
{
    public function cod()
    {
        return $this->getData('Cash on Delivery', 'cod');
    }

    private function getData($pageTitle = 'Orders', $scope = null)
    {
        $query = Order::latest()->searchable(['order_number', 'user:username', 'user:firstname', 'user:lastname']);

        if ($scope) $query->$scope();

        $orders = $query->paginate(getPaginate());

        return view('admin.order.list', compact('pageTitle', 'orders'));
    }

    public function index()
    {
        return $this->getData();
    }

    public function pending()
    {
        return $this->getData('Pending Orders', 'pending');
    }

    public function dispatched()
    {
        return $this->getData('Dispatched Orders', 'dispatched');
    }

    public function delivered()
    {
        return $this->getData('Delivered Orders', 'delivered');
    }

    public function processing()
    {
        return $this->getData('Processing Orders', 'processing');
    }

    public function completed()
    {
        return $this->getData('Completed Orders', 'completed');
    }

    public function returned()
    {
        return $this->getData('Returned Orders', 'returned');
    }

    public function cancelled()
    {
        return $this->getData('Cancelled Orders', 'cancelled');
    }

    public function details($id)
    {
        $order = Order::findOrFail($id);

        $pageTitle = 'Order details - ' . $order->order_number;

        return view('admin.order.details', compact('pageTitle', 'order'));
    }

    public function changeStatus(Request $request, $id, OrderManager $orderManager)
    {
        $order = Order::with('user', 'deposit')->findOrFail($id);

        if ($order->status == Status::ORDER_DELIVERED) {
            $notify[] = ['error', 'This order has already been delivered'];
            return back()->withNotify($notify);
        }

        DB::beginTransaction();
        try {
            if ($order->status == Status::ORDER_PENDING) {
                $order->status = Status::ORDER_PROCESSING;
            } else {
                $order->status += 1;
            }

            $order->save();

            if ($order->status == Status::ORDER_PROCESSING) {
                $action = 'Processing';
                $orderManager->stockLog($order);
            } elseif ($order->status == Status::ORDER_DISPATCHED) {
                $action = 'Dispatched';
            } elseif ($order->status == Status::ORDER_DELIVERED) {
                $action = 'Delivered';
                
                if ($order->isCod()) {
                    $order->payment_status = Status::PAYMENT_SUCCESS;
                    $order->save();
                }
            }

            $this->sendOrderMail($order);

            DB::commit();

            $notify[] = ['success', 'Order status changed to ' . strtolower($action)];
            return back()->withNotify($notify);
        } catch(\Exception $e) {
            DB::rollBack();
            $notify[] = ['error', $e->getMessage()];
            return back()->withNotify($notify);
        }
    }


    public function cancelStatus($id, OrderManager $orderManager)
    {
        $order = Order::findOrFail($id);

        if ($order->status != Status::ORDER_PENDING && $order->status != Status::ORDER_PROCESSING) {
            $notify[] = ['error', 'You can\'t cancel the order'];
            return back()->withNotify($notify);
        }

        try {
            // re stock
            $orderManager->stockLog($order, '+');

            if ($order->coupon) {
                $order->coupon->delete();
            }

            $order->status = Status::ORDER_CANCELLED;
            $order->save();

            $this->sendOrderMail($order);

            $notify[] = ['success', 'Order status changed to cancelled'];
            return back()->withNotify($notify);
        } catch(\Exception $exception) {
            $notify[] = ['error', $exception->getMessage()];
            return back()->withNotify($notify);
        }
    }

    public function returnStatus($id, OrderManager $orderManager)
    {
        $order = Order::findOrFail($id);

        if ($order->status != Status::ORDER_DISPATCHED && $order->status != Status::ORDER_DELIVERED) {
            $notify[] = ['error', 'You can\'t change the status to return'];
            return back()->withNotify($notify);
        }

        try {
            // re stock
            $orderManager->stockLog($order, '+');

            if ($order->coupon) {
                $order->coupon->delete();
            }

            $order->status = Status::ORDER_RETURNED;
            $order->save();

            $this->sendOrderMail($order);

            $notify[] = ['success', 'Order status changed to returned'];
            return back()->withNotify($notify);
        } catch(\Exception $exception) {
            $notify[] = ['error', $exception->getMessage()];
            return back()->withNotify($notify);
        }
    }

    private function sendOrderMail($order)
    {
        $shortCode = [
            'site_name' => gs('site_name'),
            'order_id' => $order->order_number,
        ];

        $userNotification = new UserNotification();
        $userNotification->user_id = $order->user_id;
        $title = 'Order #' . $order->order_number;

        if ($order->status == Status::ORDER_PROCESSING) {
            $template = 'ORDER_ON_PROCESSING_CONFIRMATION';
            $title .= ' is processing';
        } elseif ($order->status == Status::ORDER_DISPATCHED) {
            $template = 'ORDER_DISPATCHED_CONFIRMATION';
            $title .= ' has been dispatched';
        } elseif ($order->status == Status::ORDER_DELIVERED) {
            $template = 'ORDER_DELIVERY_CONFIRMATION';
            $title .= ' has been delivered';
        } elseif ($order->status == Status::ORDER_CANCELLED) {
            $template = 'ORDER_CANCELLATION_CONFIRMATION';
            $title .= ' has been cancelled';
        } elseif ($order->status == Status::ORDER_RETURNED) {
            $template = 'ORDER_RETURNED_CONFIRMATION';
            $title .= ' has been cancelled';
        }

        $userNotification->title = $title;
        $userNotification->click_url = urlPath($order->user_id ? 'user.order.details' : 'order.details', $order->order_number);
        $userNotification->save();

        $user = $order->user_id ? $order->user : $order->guest;
        notify($user, $template, $shortCode, $order->guest ? ['email'] : null);
    }

    public function invoice($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        $pageTitle = 'Order Invoice';

        $pdf = Pdf::loadView('prints.invoice', compact('order', 'pageTitle'));

        return $pdf->stream('invoice-' . $order->order_number . '.pdf');
    }
}
