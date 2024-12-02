@extends('layouts.admin')

<head>
    <link href="{{ url('css/admin.css') }}" rel="stylesheet">
</head>

@section('content')
<section class="container-content p-5">
    <h1 class="fs-1 fw-bold mb-6">Report nº {{ $report->id }}</h1>
    @if ($report->type == 'Event')
        <h2 class="fs-2 mb-4"><strong>Type of report:</strong> Event </h2>
    @else
        <h2 class="fs-2 mb-4"><strong>Type of report:</strong> Request to be verified host </h2>
    @endif
    <div class="card">
        <div class="card-body">
            @if ($report->status == 'Resolved')
                <p id="solved" class="card-text custom-tag fs-3 mb-3"><strong>Report solved by:</strong> {{ $report->admin->name }}</p>
            @endif

            <p class="card-text fs-3"><strong>Reporter:</strong> {{ $report->reporter ? $report->reporter->name : 'Unknown' }}</p>
            <div class="d-flex gap-6 mb-2">
                <p class="card-text fs-3"><strong>Date:</strong> {{ $report->date_time->format('d/m/Y') }}</p>
                <p class="card-text fs-3"><strong>Time:</strong> {{ $report->date_time->format('H:i') }}</p>
            </div>
            @if ($report->type == 'Event')
                <p class="card-text fs-3"><strong>Event:</strong> {{ $report->event ? $report->event->name : 'N/A' }}</p>
            @endif
            <p class="card-text fs-3"><strong>Message:</strong> {{ $report->message }}</p>
        </div>
    </div>
    
    @if ($report->status == 'Pending')
        <div class="d-flex p-6 gap-6 justify-content-center">
            <form action="{{ route('admin.reports.updateKeep', ['id' => $report->id]) }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="button solve-button w-[100px]"> Solved </button>
            </form> 

            <form action="{{ route('admin.reports.updateDel', ['id' => $report->event->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this event?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="button delete-button w-[140px]">Delete event </button>
            </form>
        </div>   
    @endif
</section>
@endsection
