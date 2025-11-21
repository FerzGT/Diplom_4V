document.addEventListener('DOMContentLoaded', () => {
    const main = document.querySelector('.main');
    if (!main) return;

    const wrapper = main.querySelector('.buying-scheme__wrapper');
    const acceptinButton = main.querySelector('.acceptin-button');
    const screeningId = parseInt(main.dataset.screeningId);

    fetch(`/api/screenings/${screeningId}`)
        .then(response => {
            if (!response.ok) throw new Error('Ошибка сети');
            return response.json();
        })
        .then(data => {
            renderHall(data);
        })
        .catch(err => {
            console.error('Ошибка загрузки данных:', err);
        });
   
    // Рендеринг зала и мест
    function renderHall(screening) {
        if (!wrapper || !screening) return;
        wrapper.innerHTML = '';

        const hall = screening.hall;
        if (!hall) return;

        const booked = screening.booked_seats || [];

        for (let row = 1; row <= hall.rows; row++) {
            const rowDiv = document.createElement('div');
            rowDiv.classList.add('buying-scheme__row');

            const seatsPerRow = hall.seats.filter(s => s.row_number === row);
            let number = 1;

            seatsPerRow.forEach(seat => {
                const seatSpan = document.createElement('span');
                seatSpan.dataset.seatId = seat.id;
                seatSpan.dataset.number = seat.type !== 'disabled' ? number++ : '';
                seatSpan.classList.add('buying-scheme__chair');

                // Назначение классов в зависимости от состояния
                if (booked.includes(seat.id)) {
                    seatSpan.classList.add('buying-scheme__chair_taken');
                } else {
                    switch (seat.type) {
                        case 'vip':
                            seatSpan.classList.add('buying-scheme__chair_vip');
                            break;
                        case 'standart':
                            seatSpan.classList.add('buying-scheme__chair_standart');
                            break;
                        case 'disabled':
                            seatSpan.classList.add('buying-scheme__chair_disabled');
                            seatSpan.setAttribute('title', 'Доступно только для зрителей с ограниченными возможностями');
                            break;
                        default:
                            break;
                    }
                }

                // Обработка клика по доступным местам
                if (!booked.includes(seat.id) && seat.type !== 'disabled') {
                    seatSpan.addEventListener('click', () => {
                        seatSpan.classList.toggle('buying-scheme__chair_selected');
                    });
                }

                rowDiv.appendChild(seatSpan);
            });

            wrapper.appendChild(rowDiv);
        }
    }

    // Обработка подтверждения выбора
    if (acceptinButton) {
        acceptinButton.addEventListener('click', () => {
            const selectedSeats = [...wrapper.querySelectorAll('.buying-scheme__chair_selected')];

            if (!selectedSeats.length) return alert('Выберите хотя бы одно место!');

            // Получение данных о выбранных местах
            const seatsData = selectedSeats.map(seat => ({
                id: seat.dataset.seatId,
                number: seat.dataset.number,
            }));

            fetch('/process-payment', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    screening_id: screeningId,
                    seats: seatsData.map(s => s.id),
                    seat_numbers: seatsData.map(s => s.number),
                }),
            })
            .then(response => {
                if (!response.ok) throw new Error('Ошибка сети');
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    location.href = '/payment';
                } else {
                    alert('Ошибка при бронировании: ' + (data.message || 'Попробуйте еще раз.'));
                }
            })
            .catch(err => {
                console.error('Ошибка бронирования:', err);
                alert('Произошла ошибка. Попробуйте еще раз.');
            });
        });
    }
});