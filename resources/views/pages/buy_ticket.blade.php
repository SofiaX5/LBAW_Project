@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="my-4">Buy Ticket for Event: {{ $event->name }}</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $event->name }}</h5>
            <p class="card-text">Date: {{ $event->date_time }}</p>

            @if($ticket != NULL)
            <form action="{{ route('tickets.refund') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="event_id" value="{{ $event->id }}">
                <input type="hidden" name="user_id" value="{{ $user_id }}">
                <input type="hidden" name="price" value="{{ $event->ticket_price }}">
                <p class="card-text">Date of purshase: {{ $ticket->purchase_date }}</p>
                <div class="form-group">
                    <label for="price">Ticket Price:</label>
                    <input type="text" class="form-control" id="price" name="price" value="{{ number_format($event->ticket_price, 2) }}" disabled>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Refund Ticket</button>
            </form>
            @else
            <form action="{{ route('tickets.store') }}" method="POST">
                @csrf
                <input type="hidden" name="event_id" value="{{ $event->id }}">
                <input type="hidden" name="user_id" value="{{ $user_id }}">
                <input type="hidden" name="price" value="{{ $event->price }}">
                <div class="form-group">
                    <label for="price">Ticket Price:</label>
                    <input type="text" class="form-control" id="price" name="price" value="{{ number_format($event->ticket_price, 2) }}" disabled>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Buy Ticket</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
