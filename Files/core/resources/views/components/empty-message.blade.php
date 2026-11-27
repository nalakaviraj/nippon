@props(['message' => $emptyMessage])

<div class="empty-area">
    <img class="empty-thumb" src="{{ asset('assets/images/no-data.gif') }}" alt="empty">
    <div class="empty-content">
        <p class="empty-title">@lang('No Data Found')</p>
    </div>
</div>
