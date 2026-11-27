@props(['table' => null])

@if ($table && $table->hasPages())
    <div class="card-footer py-4">
        {{ paginateLinks($table) }}
    </div>
@endif
