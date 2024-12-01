@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('title', 'home')

@section('content')

<div class="banner-container mb-5">
    <div class="banner">
        <p><span class="highlight">Gather</span> friends</p>
        <p><span class="highlight">Go</span> make memories</p>
    </div>
</div>

<section class="d-flex flex-column gap-5">
    <div class="container-content p-5">
        <h1 class="fs-2 fw-bold"> Upcoming Events </h1>
        <div class="events-container">
            <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-4">
                @foreach ($upcomingEvents as $event)
                    @include('partials.eventCard', ['event' => $event])
                @endforeach
            </div>
        </div>
    </div>

    <div class="container-content p-5">
        <h1 class="fs-2 fw-bold"> Trending Events </h1>
        <div class="events-container">
            <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-4">
                @foreach ($trendingEvents as $event)
                    @include('partials.eventCard', ['event' => $event])
                @endforeach
            </div>
        </div>
    </div>

</section>

@endsection
