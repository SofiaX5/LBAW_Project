@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>
<style>
    #roulette-list {
    display: flex; 
    overflow-x: hidden; 
    gap: 0; 
    width: 100%; 
    justify-content: flex-start; 
}

.events-container:first-of-type {
    -ms-overflow-style: none;  
    scrollbar-width: none;  
}
.events-container:first-of-type::-webkit-scrollbar { 
    display: none;  
}

.caixa {
    background-color: orange;
    margin: 0;
    padding: 10px;
    border: 1.5px solid #4CA7BB;
    width: 345px; 
    height: 150px; 
    box-sizing: border-box; 
    flex-shrink: 0;
    overflow: hidden; 
    text-align: center; 
}

.caixa h1 {
    font-size: 16px; 
    margin: 0; 
    white-space: nowrap; 
    overflow: hidden; 
    text-overflow: ellipsis; 
}
.highlighted {
    background-color: red; 
    color: white; 
    border: 2px solid darkred; /* Destaca a borda */
    transition: background-color 0.3s ease, transform 0.3s ease; 
    transform: scale(1.1); 
    z-index: 1; 
}


</style>
@section('title', 'home')

@section('content')


<div class="banner-container mb-5">
    <div class="banner">
        <p><span class="highlight">Gather</span> friends</p>
        <p><span class="highlight">Go</span> make memories</p>
    </div>
</div>

<section class="d-flex flex-column">

<div class="events-container">
    <h1 class="fs-2 fw-bold">Roulette</h1>
    <span id="selector-indicator" style="position:relative ;top: 0; left: 50%; transform: translateX(-50%); font-size: 24px; color: red;">▼</span>
    <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-5">
        <div id="roulette-list" style="gap: 0; display: flex; overflow-x: visible;">
            @foreach ($upcomingEvents as $event)
                @include('partials.eventCard2', ['event' => $event])
            @endforeach
        </div>
    </div>
    <button class="button" id="spin-button">Spin</button>
</div>


    <div class="events-container p-5">
        <h1 class="fs-2 fw-bold"> Upcoming Events </h1>
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-5">
            @foreach ($upcomingEvents as $event)
                @include('partials.eventCard', ['event' => $event])
            @endforeach
        </div>
    </div>

    <div class="events-container p-5">
        <h1 class="fs-2 fw-bold"> Trending Events </h1>
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-3 row-cols-lg-4 g-5 p-5">
            @foreach ($trendingEvents as $event)
                @include('partials.eventCard', ['event' => $event])
            @endforeach
        </div>
    </div>

</section>

@endsection

    @push('scripts')
    <script>

document.addEventListener('DOMContentLoaded', function () {
    const spinButton = document.getElementById('spin-button');
    const roulette = document.getElementById('roulette-list');
    const selectorIndicator = document.getElementById('selector-indicator'); 

    if (!spinButton || !roulette) {
        console.error("Spin button or roulette list not found.");
        return;
    }

    let currentIndex = 0;

    const alignToStart = () => {
        const items = roulette.children;
        if (items.length === 0) {
            console.error("No items in roulette.");
            return;
        }

        const itemWidth = items[0].getBoundingClientRect().width; 
        const containerWidth = roulette.parentElement.getBoundingClientRect().width; 
        const offset = (containerWidth / 2) - (itemWidth / 2); 
        roulette.style.transition = 'none'; 
        roulette.style.transform = `translateX(${offset}px)`; 
    };

    alignToStart();
    spinButton.addEventListener('click', function () {
        spinButton.disabled = true;

        const items = roulette.children;
        const totalItems = items.length;

        if (totalItems === 0) {
            alert("No events to spin!");
            spinButton.disabled = false;
            return;
        }
        Array.from(items).forEach(item => item.classList.remove('highlighted'));
        const randomIndex = Math.floor(Math.random() * totalItems);;
        //alert(`Selected index: ${randomIndex}`);

        const itemWidth = document.getElementById('ev').getBoundingClientRect().width;
        //alert(`Largura: ${document.getElementById('ev').offsetWidth}`);

        const totalWidth = itemWidth * totalItems; 
        const containerWidth = roulette.parentElement.getBoundingClientRect().width;
        const position = randomIndex * itemWidth;
        const offset = (containerWidth / 2) - (itemWidth / 2); 
        //alert(`Selected Event: ${-position - currentIndex + offset}`);
        
        roulette.style.transition = 'transform 3s ease-out';
        roulette.style.transform = `translateX(${-position - currentIndex + offset}px)`;

        setTimeout(() => {
            currentIndex = randomIndex;
            items[currentIndex].classList.add('highlighted');
            spinButton.disabled = false;
        }, 3000);
    });
});





</script>
    @endpush

