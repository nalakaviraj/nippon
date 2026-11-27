@php
    $clientElement = getContent('client.element', false, orderById: true);
@endphp
<section class="clients-section">
    <div class="outer-container clients-carousel owl-carousel owl-theme owl-dots-none">
        @foreach ($clientElement as $client)
            <div class="clients-logo">
                <a href="javascript:void(0)">
                    <img src="{{ frontendImage('client', $client?->data_values?->image ?? '', '140x30') }}"
                        alt="@lang('image')">
                </a>
            </div>
        @endforeach
    </div>
</section>
