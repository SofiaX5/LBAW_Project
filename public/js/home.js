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
        const itemWidth = document.getElementById('ev').getBoundingClientRect().width;
        const totalWidth = itemWidth * totalItems; 
        const containerWidth = roulette.parentElement.getBoundingClientRect().width;
        const position = randomIndex * itemWidth;
        const offset = (containerWidth / 2) - (itemWidth / 2);         
        roulette.style.transition = 'transform 3s ease-out';
        roulette.style.transform = `translateX(${-position - currentIndex + offset}px)`;

        setTimeout(() => {
            currentIndex = randomIndex;
            items[currentIndex].classList.add('highlighted');
            spinButton.disabled = false;
        }, 3000);
    });
});