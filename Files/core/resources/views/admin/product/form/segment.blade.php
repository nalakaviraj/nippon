<div class="col-md-12">
    <div class="card mt-4">

        <div class="card-header is-sticky">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="card-title">@lang('Product Data')</h5>

                <div>
                    @isset($product)
                        <a target="_blank" class="btn btn--sm btn--info" href="{{ route('product.details', $product->slug) }}"><i class="las la-store"></i>@lang('View In Store')</a>
                    @endisset
                    <button type="submit" class="btn btn-primary">
                        <i class="las la-save"></i>
                        @lang('Save')
                    </button>
                    <button type="button" class="btn btn-primary" id="productAiGenerate" data-only-tab="#v-pills-basic">
                        <i class="las la-brain"></i>
                        @lang('Auto Generate (AI)')
                    </button>
                </div>
            </div>

            @if (isset($globalConfigs) && !empty($globalConfigs->header_position))
                @foreach ($globalConfigs->forms as $gConfig)
                    @include($gConfig->view)
                @endforeach
            @endif
        </div>
        <div class="card-body">
            <div class="d-flex gap-4">
                <div class="nav flex-column segment-nav">
                    @foreach ($segments as $segment)
                        @if ($segment)
                        <button class="product-sidebar-btn nav-link {{ lcfirst(str_replace(' ', '', ucwords($segment->title))) . 'Segment' }} {{ $loop->first ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#v-pills-{{ titleToKey($segment->title) }}" type="button" role="tab" aria-controls="v-pills-{{ titleToKey($segment->title) }}" aria-selected="true">
                                @if(method_exists($segment, 'getIcon'))
                                    {{ $segment->getIcon() }}
                                @endif
                                <span class="segment-title">{{ __($segment->title) }}</span>
                            </button>
                        @endif
                    @endforeach
                </div>
                <div class="tab-content segment-content">
                    @foreach ($segments as $segment)
                        @if ($segment)
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="v-pills-{{ titleToKey($segment->title) }}">
                                @include($segment->view, ['type' => $type, 'segment' => $segment])
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@push('style')
    <style>
        .is-sticky {
            position: sticky;
            top: 0;
            z-index: 99999;
            background-color: #ffffff !important;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            function syncAiButton(targetSelector) {
                const $btn = $('#productAiGenerate');
                if (!$btn.length) {
                    return;
                }
                const onlyTab = $btn.data('only-tab');
                const isVisible = !onlyTab || onlyTab === targetSelector;
                $btn.toggleClass('d-none', !isVisible);
            }

            $('.product-sidebar-btn').on('click', function() {
                const theTarget = $(this).attr('data-bs-target');
                $('[name="redirect_tab"]').val(theTarget);
                history.replaceState(null, null, theTarget);
                syncAiButton(theTarget);
            });

            $(document).ready(function () {
                const hash = window.location.hash;
                if (hash) {
                    $(`.product-sidebar-btn[data-bs-target="${hash}"]`).trigger('click');
                } else {
                    const firstTarget = $('.product-sidebar-btn.active').attr('data-bs-target');
                    syncAiButton(firstTarget);
                }
            });

            $('#productAiGenerate').on('click', function() {
                const $btn = $(this);
                const sanitizePromptValue = (val) => {
                    return String(val || '')
                        .replace(/[\r\n]+/g, ' ')
                        .replace(/"/g, "'")
                        .trim();
                };

                const category = sanitizePromptValue($('#category').val());
                const keywords = sanitizePromptValue($('#keywords').val());
                const existingName = sanitizePromptValue($('#name').val());

                let prompt = 'Generate product name, short description, and description for an ecommerce product.';
                if (category) {
                    prompt += ` Category: ${category}.`;
                }
                if (keywords) {
                    prompt += ` Keywords: ${keywords}.`;
                }
                if (existingName) {
                    prompt += ` Name idea: ${existingName}.`;
                }

                $btn.attr('disabled', true).addClass('disabled');

                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    },
                    url: "{{ route('admin.product.ai.generate') }}",
                    method: "POST",
                    data: {
                        prompt: prompt
                    },
                    success: function(response) {
                        const payload = response.data?.fields ? response.data : response.data?.data || response.data || {};
                        if (response.status === 'success') {
                            const fields = payload?.fields || {};
                            if (fields.name) {
                                $('[name="name"]').val(fields.name);
                            }
                            if (fields.short_description) {
                                const $short = $('[name="short_description"]');
                                $short.val(fields.short_description);
                                setNicContent($short, fields.short_description);
                            }
                            if (fields.description) {
                                const $desc = $('[name="description"]');
                                $desc.val(fields.description);
                                setNicContent($desc, fields.description);
                            }
                            notify('success', response.message?.success?.[0] || "@lang('Generated successfully')");
                            return;
                        }

                        let msg = response.message;
                        if (Array.isArray(msg)) {
                            msg = msg.join('\n');
                        } else if (typeof msg === 'object' && msg) {
                            const key = Object.keys(msg)[0];
                            msg = msg[key] || "@lang('Something went wrong')";
                        }
                        notify('error', msg || "@lang('Something went wrong')");
                    },
                    error: function(xhr) {
                        let msg = xhr.responseJSON?.message || "@lang('Something went wrong')";
                        if (Array.isArray(msg)) {
                            msg = msg.join('\n');
                        } else if (typeof msg === 'object' && msg) {
                            const key = Object.keys(msg)[0];
                            msg = msg[key] || "@lang('Something went wrong')";
                        }
                        notify('error', msg);
                    },
                    complete: function() {
                        $btn.removeAttr('disabled').removeClass('disabled');
                    }
                });
            });

            function setNicContent($el, content) {
                const id = $el.attr('id');
                if (!id || typeof window.nicEditors === 'undefined') {
                    return;
                }
                const nic = nicEditors.findEditor(id);
                if (nic && typeof nic.setContent === 'function') {
                    nic.setContent(content);
                }
            }
        })(jQuery);
    </script>
@endpush
