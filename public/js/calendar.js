const calendarDays = document.getElementById('calendar-days');
const currentMonthElement = document.getElementById('current-month');
const prevMonthButton = document.getElementById('prev-month');
const nextMonthButton = document.getElementById('next-month');

let currentDate = new Date();

function renderCalendar() {
    const daysContainer = calendarDays.querySelectorAll('.calendar-day, .blank');
    daysContainer.forEach(day => day.remove());

    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();

    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);

    currentMonthElement.textContent = firstDay.toLocaleDateString('en-US', {
        month: 'long',
        year: 'numeric'
    });

    const startDayOfWeek = firstDay.getDay();
    for (let i = 0; i < startDayOfWeek; i++) {
        const blankDay = document.createElement('div');
        blankDay.classList.add('calendar-day', 'blank');
        calendarDays.appendChild(blankDay);
    }

    for (let day = 1; day <= lastDay.getDate(); day++) {
        const dayElement = document.createElement('div');
        dayElement.classList.add('calendar-day', 'fs-4', 'w-[50px]', 'h-[50px]', 'd-flex', 'justify-content-center', 'align-items-center');
        dayElement.textContent = day;

        const today = new Date();
        if (day === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
            dayElement.classList.add('current');
            dayElement.classList.add('d-flex', 'flex-column');
            dayElement.innerHTML = `
                <span class="today">${day}</span>
                <span class="today fs-6">Today</span>
            `;
        }
        calendarDays.appendChild(dayElement);
    }

    // My events
    const allEvents = [...eventsAttend, ...eventsAttended];

    allEvents.forEach(event => {
    const eventDate = new Date(event.date_time);
    const year = eventDate.getFullYear();
    const month = eventDate.getMonth();
    const day = eventDate.getDate();

    if (year === currentDate.getFullYear() && month === currentDate.getMonth()) {
        const dayElements = calendarDays.querySelectorAll('.calendar-day');

        dayElements.forEach(dayElement => {
            if (parseInt(dayElement.textContent) === day) {
                dayElement.classList.add('event');

                const eventInfo = document.createElement('div');
                eventInfo.classList.add('event-calendar-info');
                eventInfo.innerHTML = `
                    <strong>${event.name}</strong><br>
                    ${new Date(event.date_time).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                `;

                dayElement.appendChild(eventInfo);
            }
        });
    }
});
}

prevMonthButton.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
});

nextMonthButton.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
});

renderCalendar();
