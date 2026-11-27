@extends('Template::layouts.master')
@section('content')

    <div class="data-table">
        <div class="data-table__header">
            <h5 class="data-table__title">
                {{ __($pageTitle) }}
            </h5>

            <a href="{{ route('ticket.open') }}" class="btn btn--base btn--sm">
                <i class="las la-plus"></i>
                @lang('Create New')
            </a>
        </div>
        <div class="data-table__body">
            <div class="table--responsive">
                <table class="table table--custom table--responsive-sm">
                    <thead>
                        <tr>
                            <th>@lang('Subject')</th>
                            <th>@lang('Status')</th>
                            <th>@lang('Priority')</th>
                            <th>@lang('Last Reply')</th>
                            <th>@lang('Action')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($supports as $support)
                            <tr>
                                <td> <a href="{{ route('ticket.view', $support->ticket) }}" class="fw-bold text--base">
                                        [@lang('Ticket')#{{ $support->ticket }}] {{ __($support->subject) }} </a></td>
                                <td>
                                    @php echo $support->statusBadge; @endphp
                                </td>
                                <td>
                                    @php echo $support->priorityBadge; @endphp
                                </td>
                                <td>{{ diffForHumans($support->last_reply) }} </td>

                                <td>
                                    <a href="{{ route('ticket.view', $support->ticket) }}" class="btn btn--icon btn--base btn--sm">
                                        <i class="las la-desktop"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="100%">
                                    <x-empty-message message="No support found" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($supports->hasPages())
        {{ paginateLinks($supports) }}
    @endif
@endsection
