@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('content')
<section class="d-flex gap-3">
    <div class="container-content w-25 p-5">
        <form method="GET" action="{{ route('events.search') }}">
            <div class=" d-flex justify-content-between align-items-center">
                <h1 class="fs-2 fw-bold"> Filters </h1>
                <button type="submit" class="button d-flex align-items-center h-[35px] fs-5 mt-6 ml-6"> Apply </button>
            </div>

            <div class="filter-group">
                <label for="query">Search</label>
                <input type="text" name="query" id="query" value="{{ old('query', $query) }}">
            </div>

            <div class="filter-group">
                <label>Tags</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($tags as $tag)
                        <div class="tag">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                                {{ in_array($tag->id, old('tags', $tagsChecked)) ? 'checked' : '' }}>
                            <p class="fs-5"> {{ $tag->name }} </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="filter-group">
                <label for="min_capacity">Min Capacity</label>
                <input type="number" name="min_capacity" id="min_capacity" value="{{ old('min_capacity', $minCapacityChecked) }}" placeholder="Min Capacity">
            </div>

            <div class="filter-group">
                <label for="max_capacity">Max Capacity</label>
                <input type="number" name="max_capacity" id="max_capacity" value="{{ old('max_capacity', $maxCapacityChecked) }}" placeholder="Max Capacity">
            </div>

            <div class="filter-group">
                <label for="unlimited_capacity">Unlimited Capacity</label>
                <input type="checkbox" name="unlimited_capacity" id="unlimited_capacity" 
                    {{ old('unlimited_capacity', $unlimitedCapacityChecked) ? 'checked' : '' }}>
            </div>
        </form>
    </div>

    <div class="container-content w-75 p-5">
        @if ($events->isEmpty())
            <h1 class="fs-2 fw-bold"> No events found matching your search criteria. </h1>
        @else
            <h1 class="fs-2 fw-bold"> Search Results for "{{ $query }}" </h1>
            <div class="pagination-container fs-4">
                {{ $events->links('pagination::bootstrap-5') }}
            </div>
            <div class="events-container p-5">
                <div class="row row-cols-1 row-cols-sm-1 row-cols-md-2 row-cols-lg-3">
                    @foreach ($events as $event)
                        @include('partials.eventCard', ['event' => $event])
                    @endforeach
                </div>
            </div>
        @endif
@endsection

@push('scripts')
<script>
    /* Está a dar problemas
    document.getElementById("capacity-range").oninput = function() {
        document.getElementById("capacity-range-value").textContent = this.value;
    };
    */

    document.addEventListener('DOMContentLoaded', () => {
        const tags = document.querySelectorAll('.tag');

        tags.forEach(tag => {
            const checkbox = tag.querySelector('input[type="checkbox"]');
            
            if (checkbox.checked) {
                tag.classList.add('selected');
            }

            tag.addEventListener('click', () => {
                checkbox.checked = !checkbox.checked;
                tag.classList.toggle('selected', checkbox.checked);
            });
        });
    });

</script>
@endpush