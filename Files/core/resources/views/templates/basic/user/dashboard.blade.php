@extends('Template::layouts.master')
@section('content')
    <div class="notice"></div>
    @include('Template::user.order.widgets')
    @include('Template::user.order.order_table', ['orders' => $recentOrders,'paginate'=>false])
@endsection
