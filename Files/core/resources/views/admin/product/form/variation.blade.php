@include('admin.product.form.construct_alert')
@php
    $variationSegments = $segment->variationSegments();

    if (isset($product)) {
        $variations = $product->variations;

        $existingVariationNames = $product->variations->map(function ($variation) {
            $values = \App\Models\AttributeValue::whereIn('id', is_string($variation->attribute_values) ? json_decode($variation->attribute_values) : $variation->attribute_values)
                ->get()
                ->sortBy('attribute_id')
                ->pluck('name');
            return $values->join(' - ');
        });
    }
@endphp

<div class="card mt-3">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
        <h5 class="card-title mb-0 me-3"><i class="las la-sitemap"></i> @lang('Product Variations')</h5>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary" id="manualVariation">
                <i class="las la-plus"></i> @lang('Add Manually')
            </button>
            <button type="button" class="btn btn-primary" id="generateVariation">
                <i class="las la-cog"></i> @lang('Generate Variations')
            </button>
        </div>
    </div>

    <div class="card-body">
        <div class="manuallyAddVariation-wrapper">
            <div class="manuallyAddVariation mb-4">
                <div class="d-none empty-state-box text-center shadow-sm p-4 bg-white rounded-3 border border-2 border-dashed">
                    <div class="d-flex flex-column align-items-center justify-content-center gap-3">
                        <svg class="empty-icon text-secondary" width="96" height="96" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.75V19.25M4.75 12H19.25M6.5 6.5l11 11M6.5 17.5l11-11" />
                        </svg>

                        <h2 class="fs-5 fw-semibold text-secondary">@lang('No Attributes Yet')</h2>
                        <p class="text-muted small">@lang('Start by adding attributes to manually create variations.')</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="accordion variation-accordion" id="variationAccordion">
            @isset($product)
                @foreach ($product->variations as $key => $variation)
                    @php $variationName = $existingVariationNames[$key] ?? ''; @endphp
                    <div class="accordion-item variation-accordion-item">
                        <input type="hidden" name="variations[{{ $key }}]" value="{{ $variationName }}">

                        <h2 class="accordion-header" id="heading-{{ $key }}">
                            <button class="accordion-button variationHeading collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $key }}" aria-expanded="false" aria-controls="collapse-{{ $key }}">
                                {{ $variationName }}
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm removeVariation" data-variation="{{ $variationName }}"><i class="la la-trash"></i></button>
                        </h2>
                        <div id="collapse-{{ $key }}" class="accordion-collapse collapse" aria-labelledby="heading-{{ $key }}" data-bs-parent="#variationAccordion" data-field-wrapper>
                            <div class="accordion-body">
                                @if ($globalConfigs->tab_position)
                                    @foreach ($globalConfigs->forms as $gConfig)
                                        @include($gConfig->view, [
                                            'variation' => $variation,
                                            'key' => $key,
                                        ])
                                    @endforeach
                                @endif
                                {{-- Tab Navigation for each variation --}}
                                <ul class="nav nav-tabs" id="variationTab-{{ $key }}" role="tablist">
                                    @foreach ($variationSegments as $variationSegment)
                                        <li class="nav-item {{ 'variation' . $variationSegment->title . 'Segment' }}" role="presentation">
                                            <button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#{{ $variationSegment->title }}-tab-pane-{{ $key }}" type="button">{{ $variationSegment->title }}</button>
                                        </li>
                                    @endforeach
                                </ul>
                                {{-- Tab Content for each variation --}}
                                <div class="tab-content" id="variationTabContent-{{ $key }}">
                                    @foreach ($variationSegments as $variationSegment)
                                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $variationSegment->title }}-tab-pane-{{ $key }}">
                                            @if (method_exists($variationSegment, 'render'))
                                                {{ $variationSegment->render($variation ?? null) }}
                                            @endif
                                            @foreach ($variationSegment->segmentFields($variation->attribute_values, $variation ?? null) as $segmentField)
                                                {{ $segmentField->render() }}
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endisset
        </div>
    </div>
</div>

<div class="accordion-item variation-accordion-item variationItem d-none" data-field-wrapper>
    <input type="hidden" name="variations">
    <h2 class="accordion-header" id="heading-dynamicIndex">
        <button class="accordion-button variationHeading" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-dynamicIndex" aria-expanded="ariaExpanded" aria-controls="collapse-dynamicIndex">
            @lang('New Variation')
        </button>
        <button type="button" class="btn btn-outline-danger btn-sm removeVariation"><i class="la la-trash"></i></button>
    </h2>
    <div id="collapse-dynamicIndex" class="accordion-collapse collapse collapseShowHide" aria-labelledby="heading-dynamicIndex" data-bs-parent="#variationAccordion">
        <div class="accordion-body">
            @if ($globalConfigs->tab_position)
                @foreach ($globalConfigs->forms as $gConfig)
                    @include($gConfig->view)
                @endforeach
            @endif
            <ul class="nav nav-tabs" id="variationTab-dynamicIndex" role="tablist">
                @foreach ($variationSegments as $variationSegment)
                    <li class="nav-item {{ 'variation' . $variationSegment->title . 'Segment' }}" role="presentation">
                        <button class="nav-link {{ $loop->first ? 'active' : '' }}" id="home-tab" data-bs-toggle="tab" data-bs-target="#{{ $variationSegment->title }}-tab-pane-dynamicIndex" type="button">{{ __($variationSegment->title) }}</button>
                    </li>
                @endforeach
            </ul>

            <div class="tab-content" id="variationTabContent-dynamicIndex">
                @foreach ($variationSegments as $variationSegment)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $variationSegment->title }}-tab-pane-dynamicIndex">
                        @if (method_exists($variationSegment, 'render'))
                            {{ $variationSegment->render(isset($variation) ? $variation : null) }}
                        @endif

                        @foreach ($variationSegment->segmentFields(false, $variation ?? null) as $segmentField)
                            {{ $segmentField->render() }}
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('style')
    <style>
        .card-header h5 {
            font-weight: 600;
        }

        .border-dashed {
            border-style: dashed !important;
        }

        .empty-state-box {
            min-height: 250px;
            width: 100%;
        }

        .empty-icon {
            opacity: 0.5;
        }

        .manuallyAddVariation {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: .375rem;
            padding: 1rem;
        }

        .manuallyAddVariation:empty {
            display: none;
        }

        .manuallyAddVariation select {
            min-width: 150px;
            flex-grow: 1;
        }

        .manuallyAddVariation .btn {
            flex-shrink: 0;
        }

        .variation-accordion .variation-accordion-item {
            border: 1px solid #dee2e6;
            border-radius: .375rem;
            margin-bottom: 10px;
            overflow: hidden;
        }

        .variation-accordion .variation-accordion-item:last-child {
            margin-bottom: 0;
        }

        .variation-accordion .accordion-header {
            display: flex;
            align-items: center;
            padding-right: 1.25rem;
            background-color: #fff;
        }

        .variation-accordion .accordion-button {
            font-weight: 500;
            color: #212529;
            background-color: #fff;
            border: none;
        }

        .variation-accordion .accordion-button:not(.collapsed) {
            color: var(--bs-primary);
            background-color: #f8f9fa;
            box-shadow: none;
        }

        .variation-accordion .accordion-button:focus {
            box-shadow: none;
            border-color: rgba(0, 0, 0, .125);
        }

        .variation-accordion .accordion-button::after {
            margin-left: auto;
        }

        .variation-accordion .removeVariation {
            margin-left: 10px;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 0;
        }

        .variation-accordion .accordion-body {
            padding-top: 1rem;
        }

        .variation-accordion .nav-tabs {
            border-bottom: 1px solid #dee2e6;
        }

        .variation-accordion .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #6c757d;
            font-weight: 500;
        }

        .variation-accordion .nav-tabs .nav-link.active,
        .variation-accordion .nav-tabs .nav-item.show .nav-link {
            color: var(--bs-primary);
            background-color: transparent;
            border-color: var(--bs-primary);
        }

        .variation-accordion .tab-content {
            padding-top: 1.5rem;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            let addedVariations = [];
            @if (isset($existingVariationNames))
                addedVariations = @php echo json_encode($existingVariationNames->values()->toArray(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp;
            @endif

            let oldAttributes = [];

            let variationItemTemplate = $('.variationItem').clone();
            variationItemTemplate.removeClass('variationItem d-none');

            $('#generateVariation').on('click', function() {
                let attributes = getAttributes();

                if (!attributes) {
                    return false;
                }
                oldAttributes = attributes;
                $('#variationAccordion').html('');
                let getVariations = generateVariations(attributes);
                addedVariations = [];

                getVariations.forEach((variation, key) => {
                    let variationItemHTML = variationItemTemplate.prop('outerHTML');

                    variationItemHTML = variationItemHTML.replaceAll('dynamicIndex', key + 1);

                    if (key == 0) {
                        variationItemHTML = variationItemHTML.replace('ariaExpanded', 'true');
                        variationItemHTML = variationItemHTML.replace('collapseShowHide', 'show');
                    } else {
                        variationItemHTML = variationItemHTML.replace('ariaExpanded', false);
                        variationItemHTML = variationItemHTML.replace('variationHeading',
                            'variationHeading collapsed');
                    }

                    let variationItem = $(variationItemHTML);

                    variationItem.find('[name]').each(function() {
                        let name = $(this).attr('name');

                        if (!String(name).endsWith('[]')) {
                            $(this).attr('name', name.replace(/$/, `[${key}]`));
                        }
                    });

                    variationItem.find('[type="file"]').each(function(i, element) {});

                    variationItem.find(`[name="variations[${key}]"]`).val(variation);
                    variationItem.find('.variationHeading').text(variation);
                    variationItem.find('.removeVariation').attr('data-variation', variation);
                    addedVariations.push(variation);
                    $('#variationAccordion').append(variationItem);
                });
                $('.empty-state-box').remove();
                notify('success', 'Variation generated');
                regenerateIds();
            });

            $('#manualVariation').on('click', function() {
                let attributes = getAttributes();
                if (!attributes) {
                    return false;
                }
                oldAttributes = attributes;
                $('.manuallyAddVariation').html('');

                let html = '';

                attributes.forEach(function(attribute) {
                    html += '<select class="form-select">';
                    html += '<option value="">Select One</option>';
                    attribute.filter(a => a).forEach(attr => {
                        html += '<option value="' + attr + '">' + attr + '</option>';
                    });
                    html += '</select>';
                });
                html += '<button type="button" class="btn btn-primary addVariation">Add</button>'
                $('.manuallyAddVariation').append(html);
            });

            $(document).on('click', '.addVariation', function() {
                let attributeValues = $(this).parent().find('select').map(function() {
                    return $(this).val();
                }).get();

                if (attributeValues.some(val => val === "")) {
                    notify('error', 'Please select a value for each attribute');
                    return false;
                }

                let variation = attributeValues.join(' - ');

                if (addedVariations.includes(variation)) {
                    notify('error', 'Variation already added');
                    return false;
                }
                addedVariations.push(variation);

                let variationItemHTML = variationItemTemplate.prop('outerHTML');
                variationItemHTML = variationItemHTML.replaceAll('dynamicIndex', $('#variationAccordion')
                    .children().length + 1);

                if ($('#variationAccordion').children().length == 0) {
                    variationItemHTML = variationItemHTML.replace('ariaExpanded', 'true');
                    variationItemHTML = variationItemHTML.replace('collapseShowHide', 'show');
                } else {
                    variationItemHTML = variationItemHTML.replace('ariaExpanded', false);
                    variationItemHTML = variationItemHTML.replace('variationHeading',
                        'variationHeading collapsed');
                }

                let variationItem = $(variationItemHTML);
                let timestamp = Math.floor(Date.now() / 1000);
                variationItem.find('[name]').each(function() {
                    let name = $(this).attr('name');
                    $(this).attr('name', name.replace(/$/, `[${timestamp}]`));
                });

                variationItem.find(`[name="variations[${timestamp}]"]`).val(variation);
                variationItem.find('.variationHeading').text(variation);

                $('#variationAccordion').append(variationItem);
                notify('success', 'Variation added')
            });

            $(document).on('click', '.removeVariation', function() {
                let variation = $(this).data('variation');
                let index = addedVariations.indexOf(variation);
                if (index > -1) {
                    addedVariations.splice(index, 1);
                }
                $(this).closest('.variation-accordion-item').remove();
                notify('success', 'Variation removed');
            });

            function getAttributes() {
                let emptyAttr = false;

                $('.attributeItem:not(#attributeItem)').find('.attribute-value-name-input').each(function(index,
                    attrInput) {
                    if (!$(attrInput).val()) {
                        emptyAttr = true;
                    }
                });

                if (emptyAttr) {
                    notify('error', 'Please fill all attribute values before generating variations');
                    return false;
                }

                let numberOfAttributes = $('.attributeItem')
                    .not('#attributeItem')
                    .filter(function() {
                        return $(this).find('[name^="attribute_is_variation["]:checked').length > 0;
                    }).length;


                if (numberOfAttributes == 0) {
                    notify('error', 'Please add at least one product attribute first');
                    return false;
                }

                let attributes = [];

                for (let index = 0; index < numberOfAttributes; index++) {
                    if ($(`[name="attribute_is_variation[${index}]"]`).is(':checked')) {
                        attributes[index] = $(`input[name="attribute_value_name[${index}][]"]`)
                            .map(function() {
                                return $(this).val();
                            }).get();

                        attributes[index] = attributes[index].filter(item => item !== '');
                    }
                }

                return attributes;
            }

            function generateVariations(arrays, prefix = [], index = 0) {
                if (index === arrays.length) {
                    return [prefix.join(" - ")];
                }
                let result = [];
                for (let item of arrays[index]) {
                    result = result.concat(generateVariations(arrays, [...prefix, item], index + 1));
                }

                return result.filter(val => val);
            }

            $('form').on('submit', function(e) {
                // This logic is dangerous if not intended. It removes names from all inputs in the template.
                // Keeping it as it was in the original file.
                $('.variationItem').find(':input').each(function() {
                    $(this).removeAttr('name');
                });

                // $(document).find('[type="file"][name="single_upload[]"]').each((_, element) => {
                //     if ($(element).closest('.accordion').length == 0) {
                //         $(element).attr('name', 'single_upload');
                //     }
                // });

                $('.variation-accordion-item:not(".d-none")').each((i, element) => {
                    $(element).find('[type="file"], [name^="video_links"], [name^="kept_var_images"]').each((j, fileInput) => {
                        var name = $(fileInput).attr('name');

                        if (name) {
                            name = name.replace(/\[.*\]$/, '');
                        }
                        $(fileInput).attr('name', `${name}[${i}][]`);
                    });
                });

                // The form submission is prevented and then resubmitted in the original code.
                // This is often done to perform some processing before the actual submission.
                // For this example, I'm commenting out the default prevention to avoid breaking forms.
                // If you have a specific reason for it, you can uncomment it.
                // e.preventDefault();
                // this.submit();
            });

            function haveSameElements(arr1, arr2) {
                return arr1.length === arr2.length && arr1.sort().toString() === arr2.sort().toString();
            }

            function regenerateIds() {
                var inputElements = $('#variationAccordion').find('input,select,textarea');
                $.each(inputElements, function(index, element) {
                    element = $(element);
                    if (element.attr('type') != 'hidden') {
                        var name = element.attr('name');
                        if (name) {
                            element.closest('.form-group').find('label').attr('for', name);

                            if (name.startsWith('var_single_upload')) {
                                element.attr('id', name);
                            } else {
                                element.attr('id', name + '-' + index);
                            }
                        }
                    }
                });
            }

        })(jQuery);
    </script>
@endpush
