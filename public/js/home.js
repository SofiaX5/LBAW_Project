
document.addEventListener('DOMContentLoaded', function () {
    const spinButton = document.getElementById('spin-button');
    const roulette = document.getElementById('roulette-list');
    spinButton.disabled = true;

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
        roulette.style.transition = 'transform 3s ease-out';
        roulette.style.transform = `translateX(${offset}px)`; 
    };

    alignToStart();
    setTimeout(() => {
        spinButton.disabled = false;
    }, 3000);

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
        Array.from(items).forEach(item => item.querySelector('#card-name').style.display = "block");
        Array.from(items).forEach(item => item.querySelector('#chosen').style.display = "none");

        const randomIndex = Math.floor(Math.random() * totalItems);;
        const itemWidth = document.getElementById('ev').getBoundingClientRect().width;
        const containerWidth = roulette.parentElement.getBoundingClientRect().width;
        const position = randomIndex * itemWidth;
        const offset = (containerWidth / 2) - (itemWidth / 2);         
        roulette.style.transition = 'transform 3s ease-out';
        roulette.style.transform = `translateX(${-position - currentIndex + offset}px)`;

        setTimeout(() => {
            currentIndex = randomIndex;
            items[currentIndex].classList.add('highlighted');
            items[currentIndex].querySelector('#card-name').style.display = "none";
            items[currentIndex].querySelector('#chosen').style.display = "block";
            spinButton.disabled = false;
        }, 3000);
    });
});