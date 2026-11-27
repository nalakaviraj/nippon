@extends('Template::layouts.master')

@section('content')
    <div class="dashboard-topbar">
        <h5 class="dashboard-title">{{ __($pageTitle) }}</h5>
        <button type="button" class="btn btn--base btn--sm addBtn">
            <i class="las la-plus"></i> @lang('Add New')
        </button>
    </div>

    <div class="table--responsive">
        <table class="table table--custom table--responsive-lg">
            <thead>
                <tr>
                    <th>@lang('Title')</th>
                    <th>@lang('First name')</th>
                    <th>@lang('Last name')</th>
                    <th>@lang('Mobile')</th>
                    <th>@lang('Email')</th>
                    <th>@lang('Action')</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($addresses as $address)
                    <tr>
                        <td>{{ $address->title }}</td>
                        <td>{{ $address->firstname }}</td>
                        <td>{{ $address->lastname }}</td>
                        <td>+{{ $address->dial_code . $address->mobile }}</td>
                        <td>{{ $address->email }}</td>
                        <td>
                            <button class="btn btn--sm btn--base editBtn"
                                data-info='@php echo json_encode($address, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp'>
                                <i class="fas fa-edit me-0"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="100%" class="text-center">
                            <x-empty-message message="No address found" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($addresses->hasPages())
        {{ paginateLinks($addresses) }}
    @endif

    <div class="modal custom--modal fade" id="addressModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title modalTitle"></h6>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form--label">@lang('Title')</label>
                                <input type="text" class="form-control form--control" name="title" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form--label">@lang('Firstname')</label>
                                <input type="text" class="form-control form--control" name="firstname" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form--label">@lang('Lastname')</label>
                                <input type="text" class="form-control form--control" name="lastname" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form--label">@lang('Country')</label>
                                <select name="country" class="form--control select2" required>
                                    @foreach ($countries as $key => $country)
                                        <option data-mobile_code="{{ $country->dial_code }}" value="{{ $country->country }}"
                                            data-code="{{ $key }}">{{ __($country->country) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form--label">@lang('Mobile')</label>
                                <div class="input-group input--group">
                                    <span class="input-group-text mobile-code"></span>
                                    <input type="hidden" name="mobile_code">
                                    <input type="hidden" name="country_code">
                                    <input type="number" name="mobile" value="{{ old('mobile') }}"
                                        class="form-control form--control" required>
                                </div>
                                <small class="text--danger mobileExist"></small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form--label">@lang('Email')</label>
                                <input type="email" class="form-control form--control" name="email" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form--label">@lang('City')</label>
                                <input type="text" class="form-control form--control" name="city" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form--label">@lang('State')</label>
                                <input type="text" class="form-control form--control" name="state" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form--label">@lang('Zip')</label>
                                <input type="text" class="form-control form--control" name="zip" required>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form--label">@lang('Address')</label>
                                <input type="text" class="form-control form--control" name="address" required>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn--base w-100">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('style-lib')
    <link rel="stylesheet" href="{{ asset('assets/global/css/select2.min.css') }}">
@endpush

@push('script-lib')
    <script src="{{ asset('assets/global/js/select2.min.js') }}"></script>
@endpush

@push('style')
    <style>
        .select2-container {
            width: 100% !important;
        }
    </style>
@endpush

@push('script')
    <script>
        let modal = $('#addressModal');
        let route = `{{ route('user.address.save') }}`;

        $('.addBtn').on('click', function() {
            $('#addressModal form')[0].reset();
            $('.modalTitle').text(`@lang('Add New Address')`);
            modal.find('form').attr('action', route);
            modal.modal('show');
        });

        $('.editBtn').on('click', function() {
            const data = $(this).data('info');
            $('[name=title]').val(data.title);
            $('[name=firstname]').val(data.firstname);
            $('[name=lastname]').val(data.lastname);
            $('.mobile-code').text('+' + data.dial_code);
            $('[name=mobile]').val(data.mobile);
            $('[name=email]').val(data.email);
            $('[name=city]').val(data.city);
            $('[name=state]').val(data.state);
            $('[name=zip]').val(data.zip);
            $('[name=country]').val(data.country_name).trigger("change");
            $('[name=address]').val(data.address);
            $('.modalTitle').text(`@lang('Update New Address')`);
            // Only trigger change on the country select to update any Select2 UI.
            $('select[name="country"]').trigger('change');
            modal.find('form').attr('action', route + '/' + data.id);
            modal.modal('show');
        });

        @if ($mobileCode)
            $(`option[data-code={{ $mobileCode }}]`).attr('selected', '');
        @endif


        $('select[name=country]').on('change', function() {
            $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
            $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
            $('.mobile-code').text('+' + $('select[name=country] :selected').data('mobile_code'));
            var value = $('[name=mobile]').val();
            var name = 'mobile';
        });

        $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
        $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
        $('.mobile-code').text('+' + $('select[name=country] :selected').data('mobile_code'));
    </script>
@endpush
