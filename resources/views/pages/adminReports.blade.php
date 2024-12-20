@extends('layouts.admin')

@section('content')
<section class="container-content p-5">
    <h1 class="fs-1 fw-bold pb-2 mb-6">Reports</h1>
    @if($reports->isEmpty())
        <p>No reports found.</p>
    @else
        <div class="pagination-container fs-4 mt-3 mb-3">
            {{ $reports->links('pagination::bootstrap-5') }}
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th class="fs-3 p-3">Nº</th>
                    <th class="fs-3 p-3">Type</th>
                    <th class="fs-3 p-3">Status</th>
                    <th class="fs-3 p-3">Reporter</th>
                    <th class="fs-3 p-3">Date and Time</th>
                    <th class="fs-3 p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $report)
                    <tr>
                        <td class="fs-4 p-3">{{ $report->id }}</td>
                        <td class="fs-4 p-3">{{ $report->type }}</td>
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
    @endif
</section>
@endsection
