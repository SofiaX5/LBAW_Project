@extends('layouts.app')
<head>
    <style>
        .place input::placeholder {
            color: #c6c6c6;
        }
    </style>
</head>

@php
    $date_time = explode(' ', $event->date_time );
    $date = $date_time[0];
    $time = $date_time[1];

    $dateParts = explode('-', $date);
    $date2 = $dateParts[2] . '/' . $dateParts[1] . '/' . $dateParts[0];

    $time2 = substr($time, 0, 2) . 'h' . substr($time, 3, 2);   // Hour h Minute

    $user = Auth::user();
@endphp

@section('content')
<div class="container-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fs-1 fw-bold ml-3 mb-6">Buy Ticket</h1>
        <a class="button mr-6" href="{{ route('events.show', ['id' => $event->id]) }}"> Go back to event </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-around gap-6 ml-6 mr-6">
        <div class="w-75 d-flex flex-column gap-6 mr-6">
            <div class="card mb-6 p-6">
                <h1 class="fs-2 fw-bold mb-3" style="color: #606C76;">Personal information</h1>
                <div class="d-flex justify-content-between mr-6 ml-6">
                    <p class="fs-3"> <span class="fw-bold"> Name: </span> {{ $user->name }} </p>
                    @if (!empty($user->username))
                    <p class="fs-3"> <span class="fw-bold"> Username: </span> {{ $user->username }} </p>
                    @endif
                    <p class="fs-3"> <span class="fw-bold"> Email: </span> {{ $user->email }} </p>
                </div>
            </div>
            <div class="card p-6">
                <h1 class="fs-2 fw-bold mb-3" style="color: #606C76;">Event information</h1>
                <div class="d-flex justify-content-between mr-6 ml-6">
                    <p class="fs-3"> <span class="fw-bold"> Name: </span> {{ $event->name }} </p>
                    <p class="fs-3"> <span class="fw-bold"> Date: </span> {{ $date2 }} </p>
                    <p class="fs-3"> <span class="fw-bold"> Time: </span> {{ $time2 }} </p>
                    <p class="fs-3"> <span class="fw-bold"> Location: </span> {{ $event->location }} </p>
                </div>
            </div>
        </div>

        <div class="card w-25 ml-6 p-6">
            <h1 class="fs-2 fw-bold mb-3" style="color: #606C76;"> Payment </h1>
            <div class="card-body">
                @if($ticket != NULL)
                @php
                    $ticket_date_time = explode(' ', $ticket->purchase_date );
                    $ticket_date = $ticket_date_time[0];
                    $ticket_time = $ticket_date_time[1];

                    $ticket_dateParts = explode('-', $ticket_date);
                    $ticket_date2 = $ticket_dateParts[2] . '/' . $ticket_dateParts[1] . '/' . $ticket_dateParts[0];

                    $ticket_time2 = substr($ticket_time, 0, 2) . 'h' . substr($ticket_time, 3, 2);   // Hour h Minute

                    $user = Auth::user();
                @endphp
                    <form action="{{ route('tickets.refund') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                        <input type="hidden" name="user_id" value="{{ $user_id }}">
                        <input type="hidden" name="price" value="{{ $event->price }}">
                        <p class="fs-3"> <span class="fw-bold"> Date of purchase: </span> {{ $ticket_date2 }} </p>
                        <p class="fs-3 mb-4"> <span class="fw-bold"> Time of purchase: </span> {{ $ticket_time2 }} </p>

                        @if ($event->price == 0)
                            <div class="form-group d-flex gap-6">
                                <label for="price">Ticket Price:</label>
                                <p class="fs-3"> Free </p>
                            </div>
                        @else
                        <div class="form-group">
                            <label for="price">Ticket Price:</label>
                            <input type="text" class="form-control" id="price" name="price" value="{{ number_format($event->ticket_price, 2) }}" disabled>
                        </div>
                        @endif

                        <div class="d-flex justify-content-center">
                            <button type="submit" class="button mt-3">Refund Ticket</button>
                        </div>
                    </form>
                @else
                    <form action="{{ route('tickets.store') }}" method="POST">
                    @if ($event->ticket_price != 0)
                        <div class="form-group place mb-3">
                            <label for="cardNumber" class="form-label fs-3 medium ml-1"> Card Number</label>
                            <input type="text" class="form-control" id="cardNumber" name="cardNumber" placeholder="xxxx-xxxx-xxxx-xxxx" minlength="19" maxlength="19" required>
                        </div>

                        <div class="d-flex justify-content-between align-items-center gap-6 mb-3">
                            <div class="form-group w-50">
                                <label for="expiryDate" class="form-label fs-3 medium ml-1"> Expire Date </label>
                                <input type="month" class="form-control" id="expiryDate" name="expiryDate" required>
                            </div>
                            <div class="form-group place w-50 mt-3">
                                <label for="cvv" class="form-label fs-3 medium m-0"> CVV </label>
                                <input type="text" class="form-control" id="cvv" name="cvv" placeholder="123" minlength="3" maxlength="3" required>
                            </div>
                        </div>
                    @endif
                        @csrf
                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                        <input type="hidden" name="user_id" value="{{ $user_id }}">
                        <input type="hidden" name="price" value="{{ $event->ticket_price }}">

                        @if ($event->ticket_price == 0)
                        <div class="form-group d-flex gap-6">
                            <label for="price">Ticket Price:</label>
                            <p class="fs-3"> Free </p>
                        </div>
                        @else
                        <div class="form-group">
                            <label for="price">Ticket Price:</label>
                            <input type="text" class="form-control" id="price" name="price" value="{{ number_format($event->ticket_price, 2) }}" disabled>
                        </div>
                        @endif

                        <div class="d-flex justify-content-center">
                            <button type="submit" class="button mt-3">Buy Ticket</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
