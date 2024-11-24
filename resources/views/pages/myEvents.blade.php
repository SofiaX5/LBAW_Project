@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('title', '{{ $event->name }}')


@section('content')

<section id="my-events" class="d-flex flex-column gap-5">
    <div class="events-container p-5">
        <h1 class="fs-2"> Host Events </h1>
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-ld-4 g-5 p-5">
            @foreach ($eventsHost as $eventHost)
                @include('partials.myEventCard', ['event' => $eventHost, 'type' => "Host"])
            @endforeach
        </div>
    </div>
    
</section>

@endsection

@section('content')
<div class="container">
    <h1>Eventos de </h1>
    @if ($eventsAttend->isEmpty())
        <p>Este usuário não participou de nenhum evento.</p>
    @else
        <div class="row">
            @foreach ($eventsAttend as $event)
                <div class="col-md-4">
                    <div class="card">
                        <img class="card-img-top" src="{{ $event->image_url }}" alt="Imagem do evento">
                        <div class="card-body">
                            <h5 class="card-title">{{ $event->name }}</h5>
                            <p class="card-text">{{ $event->description }}</p>
                            
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection