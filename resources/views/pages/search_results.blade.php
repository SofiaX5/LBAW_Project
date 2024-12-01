@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('content')

<form method="GET" action="{{ route('events.search') }}">
    <div>
        <label for="query">Search</label>
        <input type="text" name="query" id="query" value="{{ old('query', $query) }}">
    </div>

    <div>
        <label>Tags</label>
        @foreach ($tags as $tag)
            <label>
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                    {{ in_array($tag->id, old('tags', $tagsChecked)) ? 'checked' : '' }}>
                {{ $tag->name }}
            </label>
        @endforeach
    </div>

    <div>
        <label for="min_capacity">Min Capacity</label>
        <input type="number" name="min_capacity" id="min_capacity" value="{{ old('min_capacity', $minCapacityChecked) }}" placeholder="Min Capacity">
    </div>

    <div>
        <label for="max_capacity">Max Capacity</label>
        <input type="number" name="max_capacity" id="max_capacity" value="{{ old('max_capacity', $maxCapacityChecked) }}" placeholder="Max Capacity">
    </div>

    <div>
        <label for="unlimited_capacity">Unlimited Capacity</label>
        <input type="checkbox" name="unlimited_capacity" id="unlimited_capacity" 
            {{ old('unlimited_capacity', $unlimitedCapacityChecked) ? 'checked' : '' }}>
    </div>

    <button type="submit">Apply Filters</button>
</form>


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

@endsection

@push('scripts')
<script>
    document.getElementById("capacity-range").oninput = function() {
        document.getElementById("capacity-range-value").textContent = this.value;
    };
</script>
@endpush