@extends('Template::layouts.frontend')
@section('content')
    <div class="my-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-6">
                    <div class="card custom--card">
                        <div class="card-body">
                            <div class="ban-container">
                                <div class="ban-icon">
                                    <i class="las la-ban"></i>
                                </div>
                                <h2 class="text-center text--danger">@lang('You are banned')</h2>
                                <div class="ban-content">
                                    <p class="fw-bold reason">@lang('Reason'):</p>
                                    <p>{{ $user->ban_reason }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .ban-container {
            text-align: center;
        }

        .ban-container h2{
            line-height: 1;
            margin-bottom: 10px;
        }

        .ban-icon {
            font-size: 60px;
            color: hsl(var(--danger));
            line-height: 1;
            margin-bottom: 10px;
        }

        .ban-content {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 5px;
        }

        .ban-content .reason {
            min-width: 70px;
        }
    </style>
@endpush
