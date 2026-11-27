<div class="form-group form-group--inner  {{ $dependsOn ? 'd-none' : '' }}" data-field-name="{{ $name }}">
    <label @if (in_array('required', $validation)) class="required" @endif>{{ $label }}</label>
    <div>
        <select name="{{ $name }}" class="form-control {{ $selectTwo ? 'select2' : '' }}" @if($multiple) multiple @endif>
            @foreach ($options as $key => $optionValue)
            <option value="{{ $key }}"
                @if(is_array($value) && in_array($key, $value)) selected
                @elseif($value == $key) selected
                @endif
            >{{ $optionValue }}</option>
            @endforeach
        </select>
        @if ($info)
            <p class="text-muted"><i class="las la-info-circle"></i> {{ $info }}</p>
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
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[name="{{ $dependsOn[0] }}"]').forEach(function (element) {

                element.addEventListener('{{ $event }}', function () {
                    const container = element.closest('[data-field-wrapper]');
                    if (!container) return;

                    const target = container.querySelector(`[data-field-name="{{ $name }}"]`);
                    
                    if (!target) return;

                    if (
                        (element.checked && '{{ $event }}' === 'change') ||
                        (element.value && element.value == '{{ $value }}' && '{{ $event }}' === 'change')
                    ) {
                        target.classList.remove('d-none');
                    } else {
                        target.classList.add('d-none');
                    }
                });

                element.dispatchEvent(new Event('{{ $event }}'));
            });
        });
    </script>

@endif
