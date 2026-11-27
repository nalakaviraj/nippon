@extends('Template::layouts.frontend')
@section('content')
    <section class="my-120">
        <x-payment.basic.payment :gatewayCurrency=$gatewayCurrency />
    </section>
@endsection
