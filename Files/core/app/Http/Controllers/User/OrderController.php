<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    private function data($pageTitle = 'My Orders', $scope = null)
    {
        $orders = auth()->user()->orders()->searchable(['order_number']);
        if ($scope)
            $orders->$scope();
        $orders = $orders->orderBy('id', 'desc')->paginate(getPaginate());

        return view('Template::user.order.index', compact('orders', 'pageTitle'));
    }

    public function index()
    {
        return $this->data();
    }

    public function track()
    {
        $pageTitle = 'Track Order';
        return view('Template::user.order.track', compact('pageTitle'));
    }

    public function pending()
    {
        return $this->data('Pending Orders', 'pending');
    }

    public function processing()
    {
        return $this->data('Processing Orders', 'processing');
    }

    public function unpaid()
    {
        return $this->data('Unpaid Orders', 'unpaid');
    }

    public function completed()
    {
        return $this->data('Completed Orders', 'completed');
    }

    public function cancelled()
    {
        return $this->data('Cancelled Orders', 'cancelled');
    }

    public function details($orderNumber)
    {
        $order = auth()->user()->orders()->where('order_number', $orderNumber)->firstOrFail();

        $pageTitle = 'Order Details - ' . '#' .  $order->order_number;

        $layout = 'master';

        return view('Template::user.order.details', compact('order', 'pageTitle', 'layout'));
    }

}
