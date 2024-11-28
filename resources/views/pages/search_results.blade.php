@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('content')

<section class="d-flex flex-column gap-3">
    @if ($events->isEmpty())
        <div class="events-container p-5">
            <h1 class="fs-2 fw-bold"> No events found matching your search criteria. </h1>
        </div>
    @else
        <div class="pagination-container fs-4">
            {{ $events->links('pagination::bootstrap-5') }}
        </div>
        <div class="events-container p-5">
            <h1 class="fs-2 fw-bold"> Search Results for "{{ $query }}" </h1>
            <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-5">
                @foreach ($events as $event)
                    @include('partials.eventCard', ['event' => $event])
                @endforeach
            </div>
        </div>
    @endif

    <div class="events-container p-5">
        <h1 class="fs-2 fw-bold"> Other Trending Events </h1>
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-5">
            @foreach ($trendingEvents as $event)
                @include('partials.eventCard', ['event' => $event])
            @endforeach
        </div>
    </div>

@endsection