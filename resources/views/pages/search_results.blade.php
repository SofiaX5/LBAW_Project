@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>

@section('content')
<section class="d-flex gap-3">
    <div class="container-content w-25 p-5">
    <form method="GET" action="{{ route('events.search') }}">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="fs-2 fw-bold">Filters</h1>
        <button type="submit" class="button d-flex align-items-center h-[35px] fs-5 mt-6 ml-6">Apply</button>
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
                    <p class="fs-5 fw-bold">{{ $tag->name }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="filter-group">
    <label class="fs-5">Timing</label>
    <div class="d-flex gap-2 align-items-center">
        <div class="form-check">
            <input 
                type="radio" 
                class="form-check-input" 
                name="timing" 
                id="timing-none" 
                value="" 
                {{ old('timing', $timing) === null ? 'checked' : '' }}>
            <label class="form-check-label" for="timing-none" style="font-size: 0.85rem;">None</label>
        </div>
        <div class="form-check">
            <input 
                type="radio" 
                class="form-check-input" 
                name="timing" 
                id="timing-coming" 
                value="coming" 
                {{ old('timing', $timing) === 'coming' ? 'checked' : '' }}>
            <label class="form-check-label" for="timing-coming" style="font-size: 0.85rem;">Coming Events</label>
        </div>
        <div class="form-check">
            <input 
                type="radio" 
                class="form-check-input" 
                name="timing" 
                id="timing-past" 
                value="past" 
                {{ old('timing', $timing) === 'past' ? 'checked' : '' }}>
            <label class="form-check-label" for="timing-past" style="font-size: 0.85rem;">Past Events</label>
        </div>
    </div>
</div>

<div class="filter-group">
    <label class="fs-5">Capacity</label>
    <div class="d-flex gap-2 align-items-center">
        <div class="form-check">
            <input 
                type="radio" 
                class="form-check-input" 
                name="capacity" 
                id="capacity-none" 
                value="" 
                {{ old('capacity', $capacity) === null ? 'checked' : '' }}>
            <label class="form-check-label" for="capacity-none" style="font-size: 0.85rem;">None</label>
        </div>
        <div class="form-check">
            <input 
                type="radio" 
                class="form-check-input" 
                name="capacity" 
                id="capacity-limited" 
                value="limited" 
                {{ old('capacity', $capacity) === 'limited' ? 'checked' : '' }}>
            <label class="form-check-label" for="capacity-limited" style="font-size: 0.85rem;">Limited</label>
        </div>
        <div class="form-check">
            <input 
                type="radio" 
                class="form-check-input" 
                name="capacity" 
                id="capacity-unlimited" 
                value="unlimited" 
                {{ old('capacity', $capacity) === 'unlimited' ? 'checked' : '' }}>
            <label class="form-check-label" for="capacity-unlimited" style="font-size: 0.85rem;">Unlimited</label>
        </div>
    </div>
</div>

<div class="filter-group">
    <label for="day">Day</label>
    <select name="day" id="day" class="form-select">
        <option value="" {{ old('day', $day ?? '') == '' ? 'selected' : '' }}>Any Day</option>
        @for ($i = 1; $i <= 31; $i++)
            <option value="{{ $i }}" {{ old('day', $day ?? '') == $i ? 'selected' : '' }}>
                {{ $i }}
            </option>
        @endfor
    </select>
</div>
<div class="filter-group">
    <label for="month">Month</label>
    <select name="month" id="month" class="form-select">
        <option value="" {{ old('month', $month ?? '') == '' ? 'selected' : '' }}>Any Month</option>
        @for ($i = 1; $i <= 12; $i++)
            <option value="{{ $i }}" {{ old('month', $month ?? '') == $i ? 'selected' : '' }}>
                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
            </option>
        @endfor
    </select>
</div>

<div class="filter-group">
    <label for="year">Year</label>
    <select name="year" id="year" class="form-select">
        <option value="" {{ old('year', $year ?? '') == '' ? 'selected' : '' }}>Any Year</option>
        @foreach (range(now()->year - 5, now()->year + 5) as $yr)
            <option value="{{ $yr }}" {{ old('year', $year ?? '') == $yr ? 'selected' : '' }}>
                {{ $yr }}
            </option>
        @endforeach
    </select>
</div>



</form>

    </div>

    <div class="container-content w-75 p-5">
        @if ($events->isEmpty())
            <h1 class="fs-2 fw-bold"> No events found matching your search criteria. </h1>
        @else
            <h1 class="fs-2 fw-bold"> Search Results for "{{ $query }}" </h1>
            <div class="pagination-container fs-4 mt-3 mb-3">
                {{ $events->links('pagination::bootstrap-5') }}
            </div>
            
            <div class="row row-cols-1 row-cols-sm-1 row-cols-md-2 row-cols-lg-3 g-5">
                @foreach ($events as $event)
                    @include('partials.eventCard', ['event' => $event])
                @endforeach
            </div>
            
        @endif
@endsection

@push('scripts')
<script>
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