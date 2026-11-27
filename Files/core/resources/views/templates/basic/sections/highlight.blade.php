@php
    $highlightElement = getContent('highlight.element', false, orderById: true);
@endphp

<section class="highlight my-60">
    <div class="container">
        <div class="row gy-4">
            @foreach ($highlightElement as $highlight)
                <div class="col-xl-3 col-6">
                    <div class="highlight-item">
                        <div class="highlight-item__icon">
                            @php
                                echo $highlight?->data_values?->icon ?? '';
                            @endphp
                        </div>
                        <h6 class="highlight-item__title">
                            {{ __($highlight?->data_values?->title ?? '') }}
                        </h6>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
