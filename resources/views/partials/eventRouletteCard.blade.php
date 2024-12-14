
@php
    $date_time = explode(' ', $event->date_time );
    $date = $date_time[0];
    $time = $date_time[1];

    $dateParts = explode('-', $date);
    $date2 = $dateParts[2] . '/' . $dateParts[1];   // Day/Month

    $time2 = substr($time, 0, 2) . 'h' . substr($time, 3, 2);   // Hour h Minute
@endphp

<div id="ev" class="roulette-card d-flex flex-column align-items-center justify-content-center">
    <h1 id="card-name" class="fs-3 medium"> {{ $event->name }} </h1>

    <div id="chosen">
        <a href="{{ route('events.show', ['id' => $event->id]) }}">
            <h1 class="fs-2 medium mb-2"> {{ $event->name }} </h1>
            <div class="d-flex justify-content-center gap-6 mb-1">
                <h1 class="fs-3"> {{ $date2 }} </h1>
                <h1 class="fs-3"> {{ $time2 }} </h1>
            </div>
            <h1 class="fs-3"> {{ $event->location }} </h1>
        </a>
    </div>
</div>