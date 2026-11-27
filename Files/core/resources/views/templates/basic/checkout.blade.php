@extends('Template::layouts.frontend')
@section('content')
    <x-checkout.basic.checkout :shippingZones=$shippingZones :addresses=$addresses />
@endsection
