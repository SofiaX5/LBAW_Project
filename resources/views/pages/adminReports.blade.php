@extends('layouts.admin')

@section('content')
<section class="container p-5">
    <h1 class="fs-1 fw-bold mb-6">Reports</h1>
    @if($reports->isEmpty())
        <p>No reports found.</p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th class="fs-4 p-3">Type</th>
                    <th class="fs-4 p-3">Status</th>
                    <th class="fs-4 p-3">Reporter</th>
                    <th class="fs-4 p-3">Date</th>
                    <th class="fs-4 p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $report)
                    <tr>
                        <td class="fs-5 p-3">{{ $report->type }}</td>
                        <td class="fs-5 p-3">{{ $report->status }}</td>
                        <td class="fs-5 p-3">{{ $report->reporter ? $report->reporter->name : 'Unknown' }}</td>
                        <td class="fs-5 p-3">{{ $report->date_time->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.reports.show', $report->id) }}" class="button">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="pagination">
            {{ $reports->links() }}
        </div>
    @endif
</section>
@endsection
