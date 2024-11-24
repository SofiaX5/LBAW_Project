@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('title', '{{ $event->name }}')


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