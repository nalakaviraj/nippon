@props(['category', 'name', 'level' => 0, 'selected' => [], 'parentChecked' => false])

@php
    // Determine if this specific category is selected
    $isChecked = in_array($category->id, $selected);

    // If parentChecked is true, this item MUST be checked.
    // If the category itself is selected, it MUST be checked.
    // Otherwise, it's unchecked for now.
    $shouldBeChecked = $parentChecked || $isChecked;

    // Prepare children for recursive calls
    $children = $category->children ?? collect();

    // Determine if any child is checked. This is crucial for syncing parent checkboxes.
    $anyChildChecked = false;
    if ($children->isNotEmpty()) {
        foreach ($children as $child) {
            // We need to know if any child is *ultimately* checked based on our logic
            // For the initial render, we can check against the $selected array.
            // The JS will handle the dynamic updating.
            if (in_array($child->id, $selected)) {
                $anyChildChecked = true;
                break;
            }
        }
    }
@endphp

<li class="category-item level-{{ $level }}">
    <div class="category-item-wrapper">
        {{-- Indentation is handled by CSS based on the level class --}}
        <input
            type="checkbox"
            name="{{ $name }}[]"
            value="{{ $category->id }}"
            id="cat-{{ $category->id }}"
            class="category-checkbox"
            data-level="{{ $level }}"
            data-category-id="{{ $category->id }}"
            @if ($shouldBeChecked) checked @endif
        >
        <label for="cat-{{ $category->id }}" class="category-label">
            {{ $category->name }}
        </label>
    </div>

    {{-- Render children recursively if they exist --}}
    @if ($children->isNotEmpty())
        <ul class="category-children-list">
            @foreach ($children as $childCategory)
                {{-- Pass down the 'parentChecked' status and the 'selected' array --}}
                <x-category-selector-item
                    :category="$childCategory"
                    :name="$name"
                    :level="$level + 1"
                    :selected="$selected"
                    :parentChecked="$shouldBeChecked || $anyChildChecked" {{-- Pass true if parent is checked OR any child is checked --}}
                />
            @endforeach
        </ul>
    @endif
</li>
