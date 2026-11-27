@include('admin.product.form.construct_alert')
@php
    $globalAttributes = \App\Models\Attribute::where('is_global', 1)->with('values')->get();
    $productDetails = \App\Ecommerce\Product\Product::$details;
    $attributes = $productDetails?->attributes ?? collect();
@endphp


{{-- =================================================================== --}}
{{-- START: Main Attribute Card Container                              --}}
{{-- =================================================================== --}}
<div class="card mt-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
        <h5 class="card-title mb-0 me-3"><i class="las la-tags"></i> @lang('Product Attributes')</h5>
        <div class="attribute-controls-header">
            <select class="form-control select2-basic existing-attribute-select">
                <option value="">@lang('Select Existing Attribute')</option>
                @foreach ($globalAttributes as $globalAttribute)
                    <option value="{{ $globalAttribute->id }}" data-resource="{{ json_encode($globalAttribute) }}">{{ __($globalAttribute->name) }}</option>
                @endforeach
            </select>
            <button type="button" class="btn btn-primary mwmc h-45" id="addNewAttribute"><i class="las la-plus"></i> @lang('Add New Attribute')</button>
        </div>
    </div>
    <div class="card-body">
        <div class="accordion" id="attributeAccordion">
            @foreach ($attributes as $key => $attribute)
            <div class="accordion-item attribute-accordion-item attributeItem">
                <h2 class="accordion-header">
                    <button class="accordion-button accordionButton collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#{{ 'collapse-' . $loop->index }}">
                        <span class="attributeName">{{ __($attribute->name) }}</span>
                    </button>
                    <a class="text-danger removeAttribute ms-2"><i class="las la-trash me-0"></i> @lang('Remove')</a>
                </h2>
                <div id="{{ 'collapse-' . $loop->index }}" class="accordion-collapse collapse" data-bs-parent="#attributeAccordion">
                    <div class="accordion-body">
                        <div class="attribute_form">
                            @foreach ($segment->fields() as $field)
                            @php
                                if($field->name == 'attribute_name[]'){
                                    $field->value = $attribute->name;
                                }
                                if($field->name == 'attribute_control_type[]'){
                                    $field->value = $attribute->control_type;
                                }
                                if($field->name == 'attribute_save_globally[]'){
                                    $field->value = $attribute->is_global;
                                }

                                $productAttribute = $attribute->productAttributes->where('product_id', $productDetails->id)->first();

                                if($productAttribute){
                                    if($field->name == 'attribute_is_visible[]'){
                                        $field->value = $productAttribute->is_visible;
                                    }
                                }
                            @endphp
                                <input type="hidden" name="attribute_id[]" value="{{ $attribute->id }}">
                                {{ $field->render() }}
                            @endforeach
                        </div>
                        <hr>
                        <div class="attribute-values">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5>@lang('Attribute Values')</h5>
                                <button type="button" class="btn btn-outline-primary btn-sm add-attribute-value"><i class="las la-plus"></i> @lang('Add Value')</button>
                            </div>

                            <div class="attribute-value-area table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>@lang('Name')</th>
                                            <th>@lang('Pre-Selected')</th>
                                            <th class="visualization-type text-center d-none">@lang('Visualization')</th>
                                            <th>@lang('Action')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($attribute->values as $valueKey => $value)
                                        <tr>
                                            <td>
                                                <input type="hidden" name="attribute_value_id[0][]" value="{{ $value->id }}" />
                                                <input type="text" class="form-control attribute-value-name-input" name="attribute_value_name[0][]" placeholder="Enter value name" value="{{ $value->name }}">
                                            </td>
                                            <td>
                                                <select name="attribute_value_pre_selected[0][]" class="form-control">
                                                    <option value="1" @selected($value->is_pre_selected)>@lang('Yes')</option>
                                                    <option value="0" @selected(!$value->is_pre_selected)>@lang('No')</option>
                                                </select>
                                            </td>
                                            <td class="visualization-type d-none">
                                                <input type="color" name="attribute_value_color[0][]" class="form-control colorValue" value="{{ $value->color_code }}">
                                                <div class="attribute-value-image imageValue">
                                                    <x-image-uploader image="{{ $value->image }}" class="w-100" type="productAttribute" name="attribute_value_image[0][]" id="image-upload-input_{{$key}}_{{$valueKey}}" :required=false />
                                                </div>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-outline-danger btn-sm delete-attribute-value" @disabled($attribute->values->count() == 1)><i class="las la-trash me-0"></i></button>
                                            </td>
                                        </tr>
                                        @empty
                                            {{-- If an attribute is loaded with no values, the JS will add a blank row --}}
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="accordion-item attribute-accordion-item attributeItem d-none" id="attributeItem">
    <h2 class="accordion-header">
        <button class="accordion-button accordionButton collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNew">
            <span class="attributeName">@lang('New Attribute')</span>
        </button>
        <a class="text-danger removeAttribute ms-2"><i class="las la-trash me-0"></i> @lang('Remove')</a>
    </h2>
    <div id="collapseNew" class="accordion-collapse collapse" data-bs-parent="#attributeAccordion">
        <div class="accordion-body">
            <div class="attribute_form">
                <input type="hidden" name="attribute_id[]" value="">
                @foreach ($segment->fields() as $field)
                    {{ $field->render() }}
                @endforeach
            </div>
            <hr>
            <div class="attribute-values">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>@lang('Attribute Values')</h5>
                    <button type="button" class="btn btn-outline-primary btn-sm add-attribute-value"><i class="las la-plus"></i> @lang('Add Value')</button>
                </div>
                <div class="attribute-value-area table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>@lang('Name')</th>
                                <th>@lang('Pre-Selected')</th>
                                <th class="visualization-type text-center d-none">@lang('Visualization')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <input type="hidden" name="attribute_value_id[0][]" value="" />
                                    <input type="text" class="form-control attribute-value-name-input" name="attribute_value_name[0][]" placeholder="Enter value name">
                                </td>
                                <td>
                                    <select name="attribute_value_pre_selected[0][]" class="form-control">
                                        <option value="1">@lang('Yes')</option>
                                        <option value="0" selected>@lang('No')</option>
                                    </select>
                                </td>
                                <td class="visualization-type d-none">
                                    <input type="color" name="attribute_value_color[0][]" class="form-control colorValue">
                                    <div class="attribute-value-image imageValue">
                                        <x-image-uploader image="/" name="attribute_value_image[0][]" class="w-100" type="attributeValue" :required=false />
                                    </div>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-outline-danger btn-sm delete-attribute-value" disabled><i class="las la-trash me-0"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $attrsArray = $attributes->all();
    $phpAttributeIndex = !empty($attrsArray) ? max(array_keys($attrsArray)) + 1 : 0;
@endphp

@push('script')
    <script>
        (function($) {
            "use strict";

            let attributeIndex = {{ $phpAttributeIndex }};

            // ---- EVENT LISTENERS ---- //
            $(document).on('input', '[name^="attribute_name["]', handleAttributeNameInput);
            $(document).on('change', '[name^="attribute_control_type["]', handleControlTypeChange);
            $(document).on('click', '.delete-attribute-value', handleDeleteAttributeValue);
            $(document).on('click', '.add-attribute-value', handleAddAttributeValue);
            $(document).on('click', '.removeAttribute', handleRemoveAttribute);
            $(document).on('change', '[name*="attribute_value_pre_selected"]', handlePreSelectChange);
            $('#addNewAttribute').on('click', () => handleAddAttribute());
            $('.existing-attribute-select').on('change', handleExistingAttributeSelect);

            // ---- INITIALIZATION ---- //
            init();

            function init() {
                $('.attribute-value-area').each(function() {
                    if ($(this).find('tbody tr').length === 0) {
                        const templateRow = $('#attributeItem').find('.attribute-value-area tbody tr:first').clone();
                        $(this).find('tbody').append(templateRow);
                    }
                });
                $('[name^="attribute_control_type[]"]').trigger('change');
                updateIndexes();
                @if(!request()->routeIs('admin.product.edit') && $attributes->count() == 0)
                    $("#addNewAttribute").click();
                @endif
            }

            // ---- HANDLER FUNCTIONS ---- //
            function handleAttributeNameInput() {
                let inputValue    = $(this).val();
                let attributeName = $(this).closest('.attribute-accordion-item').find('.attributeName');
                attributeName.text(inputValue.length > 0 ? inputValue : 'New Attribute');
            }

            function handleControlTypeChange() {
                let controlType   = $(this).val();
                let accordionItem = $(this).closest('.attribute-accordion-item');
                let vizType       = accordionItem.find('.visualization-type');

                vizType.addClass('d-none');
                accordionItem.find('.colorValue, .imageValue').hide();

                if (controlType === 'color' || controlType === 'color_text') {
                    accordionItem.find('.colorValue').show();
                    vizType.removeClass('d-none');
                } else if (controlType === 'image' || controlType === 'image_text') {
                    accordionItem.find('.imageValue').show();
                    vizType.removeClass('d-none');
                }
            }

            function handleDeleteAttributeValue() {
                let tbody = $(this).closest('tbody');
                if (tbody.find('tr').length > 1) {
                    $(this).closest('tr').remove();
                }
                tbody.find('.delete-attribute-value').prop('disabled', tbody.find('tr').length === 1);
            }

            function handleAddAttributeValue() {
                const tbody      = $(this).closest('.attribute-values').find('tbody');
                const rowToClone = tbody.find('tr:last').clone();

                rowToClone.find('input, textarea').val('');
                rowToClone.find('select').val('0');
                rowToClone.find('input[type="hidden"]').val('');
                rowToClone.find('.image-upload-preview').css('background-image', `url("{{ getImage('/', getFileSize('productAttribute')) }}")`);

                let newId = 'img-upload-' + Date.now() + Math.random();
                rowToClone.find('.image-upload-input').attr('id', newId);
                rowToClone.find('label[for]').attr('for', newId);

                tbody.append(rowToClone);
                tbody.find('.delete-attribute-value').prop('disabled', false);
                updateIndexes();
            }

            function handleRemoveAttribute(e) {
                e.preventDefault();
                let attributeItem       = $(this).closest('.attribute-accordion-item');
                let selectedOptionValue = attributeItem.find('[name="attribute_id[]"]').val();

                if (selectedOptionValue) {
                    $('.existing-attribute-select').find(`option[value="${selectedOptionValue}"]`).prop('disabled', false).trigger('change');
                }

                attributeItem.remove();
                updateIndexes();
            }

            function handlePreSelectChange() {
                if ($(this).val() == 1) {
                    $(this).closest('.attribute-accordion-item').find('[name*="attribute_value_pre_selected"]').not(this).val(0);
                }
            }

            function handleExistingAttributeSelect() {
                let selectedOption = $(this).find('option:selected');
                $(document).find('[name^="attribute_control_type"]').trigger('change');
                if (!selectedOption.val()) return;

                let attributeResource = selectedOption.data('resource');
                handleAddAttribute(attributeResource, true);
                selectedOption.prop('disabled', true);
                $(this).val('').trigger('change');
            }

            function handleAddAttribute(attributeResource = null, itsGlobal = false) {
                const newForm = $('#attributeItem').clone().removeClass('d-none').removeAttr('id');

                newForm.find('.accordion-collapse').attr('id', `collapse${attributeIndex}`);
                newForm.find('.accordion-button').attr('data-bs-target', `#collapse${attributeIndex}`);

                if (attributeResource) {
                    newForm.find('.attributeName').text(attributeResource.name);
                    newForm.find('[name="attribute_id[]"]').val(attributeResource.id);
                    newForm.find('[name="attribute_name[]"]').val(attributeResource.name);
                    newForm.find('[name="attribute_control_type[]"]').val(attributeResource.control_type).trigger('change');

                    if (itsGlobal) {
                        newForm.find('[name="attribute_save_globally[]"]').prop('checked', true);
                    }

                    const tbody = newForm.find('.attribute-value-area tbody');
                    tbody.empty();

                    if (attributeResource.values && attributeResource.values.length > 0) {
                        attributeResource.values.forEach(value => {
                            const valueRow = $('#attributeItem').find('.attribute-value-area tbody tr:first').clone();
                            valueRow.find('input[name*="attribute_value_id"]').val(value.id);
                            valueRow.find('input[name*="attribute_value_name"]').val(value.name);
                            valueRow.find('select[name*="pre_selected"]').val(value.is_pre_selected ? '1' : '0');
                            valueRow.find('input[name*="attribute_value_color"]').val(value.color_code);
                             if (value.image) {
                                let imageUrl = `{{ asset(getFilePath('productAttribute')) }}/${value.image}`;
                                valueRow.find('.image-upload-preview').css('background-image', `url(${imageUrl})`);
                            }
                            tbody.append(valueRow);
                        });
                    } else {
                        tbody.append($('#attributeItem').find('.attribute-value-area tbody tr:first').clone());
                    }
                    tbody.find('.delete-attribute-value').prop('disabled', tbody.find('tr').length === 1);

                } else {
                    newForm.find('.accordion-collapse').addClass('show');
                    newForm.find('.accordion-button').removeClass('collapsed');
                }

                $('#attributeAccordion').append(newForm);
                attributeIndex++;
                updateIndexes();
                 $('.select2-basic').select2({
                    dropdownParent: $('.attribute-controls-header')
                 });
            }

            function updateIndexes() {
                $("#attributeAccordion .attribute-accordion-item:not(#attributeItem)").each(function(index) {
                    $(this).find(".attribute_form [name]").each(function() {
                        this.name = this.name.replace(/\[\d*\]/, `[${index}]`);
                    });
                    $(this).find(".attribute-value-area [name]").each(function() {
                        this.name = this.name.replace(/\[\d*\]\[\]/, `[${index}][]`);
                    });
                });
            }

        })(jQuery);
    </script>
@endpush


@push('style')
    <style>
        :root {
            --custom-light: #f8f9fa;
            --custom-dark: #212529;
            --custom-border: #dee2e6;
            --custom-shadow: rgba(0, 0, 0, 0.05);
        }
        /* --- General Card & Controls --- */
        .card-header h5 {
            font-weight: 600;
        }
        .attribute-controls-header {
            display: flex;
            gap: 1rem;
            align-items: center;
            position: relative;
        }
        .attribute-controls-header .select2-container {
            min-width: 220px;
        }

        /* --- Custom Accordion Styling --- */
        #attributeAccordion .accordion-item {
            background-color: #fff;
            border: 1px solid var(--custom-border);
            border-radius: .375rem;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        #attributeAccordion .accordion-item:last-child {
            margin-bottom: 0;
        }

        #attributeAccordion .accordion-header {
            display: flex;
            align-items: center;
            padding: 0 1.25rem;
            cursor: pointer;
        }
        #attributeAccordion .accordion-button {
            background-color: transparent;
            color: var(--custom-dark);
            font-weight: 500;
            padding-left: 0;
            padding-right: 0.5rem;
            box-shadow: none !important;
            width: 100%;
        }
        #attributeAccordion .accordion-button:not(.collapsed) {
            color: var(--bs-primary);
        }
        #attributeAccordion .accordion-button::after {
            display: none; /* We don't need the default chevron */
        }
        #attributeAccordion .removeAttribute {
            opacity: 0.7;
            transition: opacity 0.2s ease;
            white-space: nowrap;
        }
        #attributeAccordion .removeAttribute:hover {
            opacity: 1;
        }

        /* --- Accordion Body --- */
        #attributeAccordion .accordion-body {
            padding: 0 1.25rem 1.25rem 1.25rem;
        }
        .attribute-values h5 {
            font-weight: 600;
            color: var(--custom-dark);
        }
        hr {
            margin: 1.5rem 0;
        }

        /* --- Attribute Values Table --- */
        .table {
            vertical-align: middle;
        }
        .table th {
            font-weight: 500;
            color: #6c757d;
        }
        .table .btn-sm {
             border-radius: 50%;
            width: 32px;
            height: 32px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 0;
        }
        /* --- Visualization Column --- */
        .attribute-value-image .image--uploader {
            width: 45px !important;
            height: 45px !important;
            border-radius: 6px;
            border: 2px solid var(--custom-border);
        }
        .attribute-value-image .image-upload-wrapper {
            height: 100% !important;
        }
        .attribute-value-image .image-upload-input-wrapper label {
            width: 18px !important;
            height: 18px !important;
            font-size: 10px;
        }
        .attribute-value-image .image--uploader > .mt-2 {
            display: none;
        }
        .attribute-value-image {
            display: flex;
            justify-content: center;
        }
    </style>
@endpush
