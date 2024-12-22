@extends('layouts.admin')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
    <link href="{{ url('css/single_event.css') }}" rel="stylesheet">
    <script src="{{ asset('js/admin_reports.js') }}" defer></script>
</head>

@section('content')
<section class="container-content p-5">
    <form id="filter-form" method="GET" action="{{ route('admin.reports.index') }}">
    <h1 class="fs-1 fw-bold pb-2 mb-6">Reports</h1> 
        
            <div class="pagination-container fs-4 mt-3 mb-3">
                {{ $reports->links('pagination::bootstrap-5') }}
            </div>

            <table id="table-reports" class="table table-striped">
                <thead>
                    <tr>
                        <th class="fs-3 p-3">Nº</th>
                        <th id="report-t" class="fs-3 p-3">
                            Type
                            <div class="dropdown-report type ml-6 pl-6">
                                <label for="type" class="label-report"></label>
                                <select name="type" id="type" class="form-control fs-4 pr-[40px]">
                                    <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>All</option>
                                    <option value="event" {{ request('type') == 'event' ? 'selected' : '' }}>Event</option>
                                    <option value="user" {{ request('type') == 'user' ? 'selected' : '' }}>User</option>
                                    <option value="verified_host" {{ request('type') == 'verified_host' ? 'selected' : '' }}>Verified Host</option>
                                    <option value="appeal_unblock" {{ request('type') == 'appeal_unblock' ? 'selected' : '' }}>Appeal Unblock</option>
                                </select>
                            </div>
                        </th>
                        <th id="report-s" class="fs-3 p-3">
                            Status
                            <div class="dropdown-report status ml-6 pl-6">
                                <label for="status" class="label-report"></label>
                                <select name="status" id="status" class="form-control fs-4 pr-[40px]">
                                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All</option>
                                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                </select>
                            </div>
                        </th>
                        <th class="fs-3 p-3">Reporter</th>
                        <th id="report-dt" class="fs-3 p-3">
                            Date and Time
                            <div class="dropdown-report date_time ml-6 pl-6">
                                <label for="date_time" class="label-report"></label>
                                <select name="date_time" id="date_time" class="form-control fs-4 pr-[40px]">
                                    <option value="desc" {{ request('date_time') == 'desc' ? 'selected' : '' }}> Des </option>
                                    <option value="asc" {{ request('date_time') == 'asc' ? 'selected' : '' }}> Asc  </option>
                                </select>
                            </div>
                        </th>
                        <th class="fs-3 p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td class="fs-4 p-3">{{ $report->id }}</td>
                            <td class="fs-4 p-3"> 
                                @if ($report->type == 'Verified Host')
                                <p id="report-verified" class="custom-tag tag-type"> {{ $report->type }} </p>
                                @else
                                    @if ($report->type == 'Appeal Unblock')
                                        <p id="report-appeal" class="custom-tag tag-type"> {{ $report->type }} </p>
                                    @else
                                        <p id="report-{{ $report->type }}" class="custom-tag tag-type"> {{ $report->type }} </p>
                                    @endif
                                @endif
                            </td>
                            <td class="fs-4 p-3"> <p id="report-{{ $report->status }}" class="custom-tag"> {{ $report->status }} </p> </td>
                            @if ($report->reporter)
                            <td class="fs-4 p-3">{{ $report->reporter ? $report->reporter->name : 'Unknown' }}</td>
                            @else
                            <td class="fs-4 p-3">{{ $report->reported ? $report->reported->name : 'Unknown' }}</td>
                            @endif
                            <td class="fs-4 p-3">{{ $report->date_time->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.reports.show', $report->id) }}" class="button">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($reports->isEmpty())
                <p class="fs-3 pt-2 pl-6">No reports found.</p>
            @endif
    </form>
</section>
@endsection
