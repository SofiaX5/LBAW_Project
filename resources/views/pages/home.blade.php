@extends('layouts.app')

<head>
    <link href="{{ url('css/event.css') }}" rel="stylesheet">
</head>
<style>
    #roulette-list {
    display: flex; /* Garante alinhamento em linha */
    overflow-x: hidden; /* Oculta itens fora da área visível */
    gap: 0; /* Sem espaço entre itens */
    width: 100%; /* Garante que o contêiner preencha a tela */
    justify-content: flex-start; /* Alinha itens à esquerda */
}

.events-container:first-of-type {
    -ms-overflow-style: none;  /* Internet Explorer 10+ */
    scrollbar-width: none;  /* Firefox */
}
.events-container:first-of-type::-webkit-scrollbar { 
    display: none;  /* Safari and Chrome */
}

.caixa {
    background-color: orange;
    margin: 0;
    padding: 10px;
    border: 1.5px solid #4CA7BB;
    width: 345px; /* Largura consistente para todos os itens */
    height: 150px; /* Altura consistente para todos os itens */
    box-sizing: border-box; /* Inclui padding e borda no tamanho total */
    flex-shrink: 0; /* Impede que o tamanho seja reduzido em layouts flex */
    overflow: hidden; /* Oculta conteúdo excedente */
    text-align: center; /* Centraliza texto */
}

.caixa h1 {
    font-size: 16px; /* Ajusta o tamanho do texto */
    margin: 0; /* Remove margens */
    white-space: nowrap; /* Evita quebras de linha */
    overflow: hidden; /* Oculta texto excedente */
    text-overflow: ellipsis; /* Adiciona "..." ao final de texto cortado */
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
    <button id="spin-button">Spin</button>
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

    if (!spinButton || !roulette) {
        console.error("Spin button or roulette list not found.");
        return;
    }

    spinButton.addEventListener('click', function () {
        spinButton.disabled = true;

        const items = roulette.children;
        const totalItems = items.length;

        if (totalItems === 0) {
            alert("No events to spin!");
            spinButton.disabled = false;
            return;
        }

        const randomIndex = Math.floor(Math.random() * totalItems);
        //alert(`Selected index: ${randomIndex}`);

        const itemWidth = document.getElementById('ev').getBoundingClientRect().width;
        //alert(`Largura: ${document.getElementById('ev').offsetWidth}`);

        const totalWidth = itemWidth * totalItems;

        const containerWidth = roulette.parentElement.getBoundingClientRect().width;
        const position = (randomIndex-4) * itemWidth;
        //alert(`Selected Event: ${position}`);
        // Aplica a transformação com animação
        roulette.style.transition = 'transform 3s ease-out';
        roulette.style.transform = `translateX(${-position}px)`;

        // Após a animação, informa o evento selecionado
        setTimeout(() => {
            const selectedEvent = items[randomIndex];
            spinButton.disabled = false;
        }, 3000);
    });
});





</script>
    @endpush

