@props([
    'model',
    'statusField' => 'status',
    'routeName',
    'confirmationMessage' => __('Are you sure to change status?'),
    'idField' => 'id',
])

@php
    $status    = data_get($model, $statusField);
    $id        = data_get($model, $idField);
    $btnClass  = $status == 0 ? 'success' : 'danger';
    $icon      = $status == 0 ? 'las la-eye' : 'las la-eye-slash';
    $label     = $status == 0 ? __('Enable') : __('Disable');
    $actionUrl = route($routeName, $id);
@endphp

<button
    {{ $attributes->merge(['class' => 'btn btn-outline-' . $btnClass . ' btn-sm confirmationBtn']) }}
    data-question="{{ $confirmationMessage }}"
    data-action="{{ $actionUrl }}"
>
    <i class="{{ $icon }}"></i> {{ $label }}
</button>
