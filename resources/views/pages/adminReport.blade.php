@extends('layouts.admin')

@section('content')
<section class="container p-5">
    <h1 class="fs-1 fw-bold mb-6">Report Details</h1>
    @if ($report->type == 'Event')
        <h2 class="fs-1 mb-4">Type of report : Event </h2>
    @else
        <h2 class="fs-1 mb-4">Type of report : Request to be verified host </h2>
    @endif
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Type: {{ $report->type }}</h5>
            @if ($report->status == 'Resolved')
                <p class="card-text"><strong>Reporte solved by :</strong> {{ $report->admin->name }}</p>
            @endif
            @if ($report->type == 'Event')
                <p class="card-text"><strong>Reporter:</strong> {{ $report->reporter ? $report->reporter->name : 'Unknown' }}</p>
                <p class="card-text"><strong>Event:</strong> {{ $report->event ? $report->event->name : 'N/A' }}</p>
            @endif
            <p class="card-text"><strong>Message:</strong> {{ $report->message }}</p>
            <p class="card-text"><strong>Date:</strong> {{ $report->date_time->format('d/m/Y H:i') }}</p>
        </div>
    </div>
    
    @if ($report->status == 'Pending')
        @if ($report->event != NULL)
    <form action="{{ route('admin.reports.updateDel', ['id' => $report->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this event?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button">Delete</button>
                                </form>
                                @endif
        <form action="{{ route('admin.reports.updateKeep', ['id' => $report->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <button type="submit" class="button">Solve</button>
        </form>    
    @endif
</section>
@endsection
