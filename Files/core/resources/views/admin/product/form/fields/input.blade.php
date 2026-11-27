<div class="form-group form-group--inner {{ $formGroupClass }} {{ $dependsOn ? 'd-none' : '' }}" data-field-name="{{ $name }}-field">
    <label @if (in_array('required', $validation) || in_array('required_if', $validation)) class="required" @endif>{{ $label }}
        @if ($question)
        <i class="las la-question" title="{{ __($question) }}"></i>
        @endif
    </label>

    <div>
        <input type="{{ $type }}" @if ($type == 'number') step="any" @endif name="{{ $name }}" class="form-control" value="{{ old($name, $value) }}" @if ($multiple) multiple @endif @if ($accept) accept="{{ $accept }}" @endif @if ($type == 'datetime-local') value="{{ $value }}" @endif>
        @if ($info)
            <p class="text-muted"><i class="las la-info-circle"></i> {{ __($info) }}</p>
        @endif
    </div>
</div>

@if ($hr)
    <hr />
@endif
@if ($dependsOn)
    @php
        $dependsOn = explode('|', $dependsOn);
        $second = explode(':', $dependsOn[1]);
        $event = $second[0];
        $value = $second[1] ?? null;
    @endphp
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[name="{{ $dependsOn[0] }}"]').forEach(function(element) {
                element.addEventListener('{{ $event }}', function() {
                    let targetField;

                    const parentAccordion = this.closest('.accordion-item');

                    if (parentAccordion) {
                        targetField = parentAccordion.querySelector(`[data-field-name="{{ $name }}-field"]`);
                    }

                    if (!targetField) {
                        targetField = document.querySelector(`[data-field-name="{{ $name }}-field"]`);
                    }

                    if ((this.checked && '{{ $event }}' === 'change') ||
                        (this.value && this.value === '{{ $value }}' && '{{ $event }}' === 'change')) {
                        targetField.classList.remove('d-none');
                    } else {
                        targetField.classList.add('d-none');
                    }
                });
                // Trigger change event on load
                element.dispatchEvent(new Event('{{ $event }}'));
            });
        });
    </script>
@endif
