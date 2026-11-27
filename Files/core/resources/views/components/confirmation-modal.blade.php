@props([
    'closeBtn' => 'btn btn--dark',
    'submitBtn' => 'btn btn--primary',
    'class' => 'close',
])
@php
    $id = $attributes['id'] ?? 'confirmationModal';
    $buttonClass = $attributes['buttonClass'] ?? 'confirmationBtn';
@endphp


<div id="{{ $id }}" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Confirmation Alert!')</h5>
                <button type="button" class="{{ $class }}" data-bs-dismiss="modal" aria-label="Close">
                    @if ($class == 'close')
                        <i class="las la-times"></i>
                    @endif
                </button>
            </div>
            <form method="POST" id="confirmation-form">
                @csrf
                <div class="modal-body">
                    <p class="question"></p>
                    {{ $slot }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="{{ $closeBtn }}"
                        data-bs-dismiss="modal">@lang('No')</button>
                    <button type="submit" class="{{ $submitBtn }}">@lang('Yes')</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('script')
    <script>
        (function($) {
            "use strict";
            $(document).on('click', @php echo json_encode('.' . $buttonClass, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp, function() {
                const modal = $(@php echo json_encode('#' . $id, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp);
                let data = $(this).data();
                modal.find('.question').text(`${data.question}`);
                modal.find('form').attr('action', `${data.action}`);
                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush
