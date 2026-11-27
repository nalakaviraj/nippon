<div class="form-group form-group--inner {{ $dependsOn ? 'd-none' : '' }}" data-field-name="{{ $name }}">
    <label>{{ __($label) }}</label>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="{{ $name }}" @checked($value == 1)>
        @if ($info)
            <p class="text-muted"><i class="las la-info-circle"></i> {{ $info }}</p>
        @endif
    </div>
</div>

@if ($dependsOn)
    @php
        $dependencies = is_array($dependsOn) ? $dependsOn : [$dependsOn];
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fieldName = @php echo json_encode($name, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp;
            const dependencies = @php echo json_encode($dependencies, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp;

            function evaluateConditions(sourceEl) {
                const container = sourceEl.closest('.form-group')?.parentElement;
                const target = container?.querySelector(`[data-field-name="${fieldName}"]`);
                let allMatch = true;

                dependencies.forEach(dep => {
                    const [depField, rest] = dep.split('|');
                    const [eventType, expectedVal] = rest.split(':');
                    const depInput = container?.querySelector(`[name="${depField}"]`);

                    if (!depInput) return;

                    let matched = false;
                    if (depInput.type === 'checkbox') {
                        matched = depInput.checked && expectedVal == 1;
                    } else {
                        matched = depInput.value == expectedVal;
                    }

                    if (!matched) {
                        allMatch = false;
                    }
                });

                if (allMatch) {
                    target?.classList.remove('d-none');
                } else {
                    target?.classList.add('d-none');
                }
            }

            dependencies.forEach(dep => {
                const [depField, rest] = dep.split('|');
                const [eventType] = rest.split(':');
                document.querySelectorAll(`[name="${depField}"]`).forEach(depInput => {
                    depInput.addEventListener(eventType, function () {
                        evaluateConditions(this);
                    });
                    // Initial trigger
                    setTimeout(() => {
                        depInput.dispatchEvent(new Event(eventType));
                    }, 50);
                });
            });
        });
    </script>
@endif
