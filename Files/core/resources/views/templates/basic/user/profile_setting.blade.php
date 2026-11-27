@extends('Template::layouts.master')
@section('content')
    <div class="card custom--card">
        <div class="card-header">
            <h5 class="card-title">
                {{ __($pageTitle) }}
            </h5>
        </div>
        <div class="card-body">
            <form class="register" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="form-group">
                        <label class="form--label">@lang('Image')</label>
                        <div class="dashboard-profile-form__header d-flex gap-3 flex-wrap justify-content-between align-items-center">
                            <div class="personal-profile">
                                <div class="personal-profile__thumb">
                                    <img src="{{ getImage(getFilePath('userProfile') . '/' . $user->image ?? '', getFileSize('userProfile')) }}"
                                        class="imagePreview" alt="@lang('img')">
                                    <div class="avatar-edit profile-pic">
                                        <input class="profilePicUpload imageInput" id="image" name="image"
                                            type="file" accept=".png, .jpg, .jpeg">
                                        <label class="profile-uploader-icon mb-0" for="image"><i
                                                class="la la-camera"></i></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-sm-6">
                        <label class="form--label required" for="firstname">@lang('First Name')</label>
                        <input type="text" class="form-control form--control" name="firstname"
                            value="{{ $user->firstname }}" required id="firstname">
                    </div>
                    <div class="form-group col-sm-6">
                        <label class="form--label required" for="lastname">@lang('Last Name')</label>
                        <input type="text" class="form-control form--control" name="lastname"
                            value="{{ $user->lastname }}" required id="lastname">
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-sm-6">
                        <label class="form--label" for="address">@lang('Address')</label>
                        <input type="text" class="form-control form--control" name="address"
                            value="{{ $user->address }}" id="address">
                    </div>
                    <div class="form-group col-sm-6">
                        <label class="form--label" for="state">@lang('State')</label>
                        <input type="text" class="form-control form--control" name="state"
                            value="{{ $user->state }}" id="state">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-sm-6">
                        <label class="form--label" for="zip">@lang('Zip Code')</label>
                        <input type="text" class="form-control form--control" name="zip"
                            value="{{ $user->zip }}" id="zip">
                    </div>

                    <div class="form-group col-sm-6">
                        <label class="form--label" for="city">@lang('City')</label>
                        <input type="text" class="form-control form--control" name="city"
                            value="{{ $user->city }}" id="city">
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn--base w-100">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .profile-info-item {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid hsl(var(--border-color));
            margin-bottom: 5px;
        }

        .profile-info-item:last-child {
            border: 0;
            margin-bottom: 0;
        }

        .profile-info-item p {
            font-size: 1rem;
        }

        .profile-info-item .title {
            font-weight: 600;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            $('.imageInput').on('change', function() {
                const input = this;
                if (!input.files || !input.files[0]) {
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    $(input).closest('.personal-profile__thumb').find('.imagePreview').attr('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
            });
        })(jQuery);
    </script>
@endpush
