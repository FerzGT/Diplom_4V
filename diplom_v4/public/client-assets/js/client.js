let selectedDate = null;
document.addEventListener('DOMContentLoaded', () => {
    const container = document.querySelector('.main');
    const days = document.querySelectorAll('.page-nav__day');

    fetch('/api/client-data')
        .then(response => response.json())
        .then(data => {
            dateNavigation();
            renderMovies(data);
        })
        .catch(err => {
            console.error('Ошибка загрузки данных:', err);
        });

    // Рендеринг фильмов и сеансов
    function renderMovies(data) {function renderMovies(data) {
  // очищаем контейнер, например
  const container = document.querySelector('.some-container'); // замените на ваш селектор
  container.innerHTML = '';

  data.forEach(movie => {
    // создаем блок фильма
    const movieDiv = document.createElement('div');
    movieDiv.classList.add('movie');

    // заголовок фильма (или другие детали)
    const title = document.createElement('h3');
    title.textContent = movie.title;
    movieDiv.appendChild(title);

    // создаем список сеансов
    const seancesList = document.createElement('div');
    seancesList.classList.add('seances');

    movie.seances.forEach(s => {
      const btn = document.createElement('button');
      btn.className = 'movie__btn';

      // допустим, s.start_time — строка вроде "12:30"
      btn.innerHTML = s.start_time;

      // сохраняем время в data-time для надежного извлечения
      btn.dataset.time = s.start_time;

      seancesList.appendChild(btn);
    });

    movieDiv.appendChild(seancesList);
    container.appendChild(movieDiv);
  });

  // после рендера вызываем блокировку
  blockPastSeances();
}}

    // Навигация по датам
    function dateNavigation() {
     /*  days.forEach(day => {
            day.addEventListener('click', e => {
                e.preventDefault();

                days.forEach(d => d.classList.remove('page-nav__day_chosen'));
                day.classList.add('page-nav__day_chosen');

                fetch('/api/client-data')
                    .then(response => response.json())
                    .then(data => {
                        renderMovies(data);
                    })
                    .catch(err => {
                        console.error('Ошибка обновления данных:', err);
                    });
            });
        });*/
        days.forEach(day => {
        day.addEventListener('click', e => {
            e.preventDefault();

            // Убираем выделение со всех
            days.forEach(d => d.classList.remove('page-nav__day_chosen'));

            // Выделяем выбранный
            day.classList.add('page-nav__day_chosen');

            // Получение даты из data-атрибута
            const selectedDate = day.dataset.date; 

            // Загружаем данные по выбранной дате
            loadMoviesByDate(selectedDate);
    });
    });        
    }
    document.querySelectorAll('.page-nav__day').forEach(day => {
    day.addEventListener('click', e => {
    e.preventDefault();

    // Убираем выделение у всех дат
    document.querySelectorAll('.page-nav__day').forEach(d => d.classList.remove('page-nav__day_chosen'));
    // Выделяем выбранную
    day.classList.add('page-nav__day_chosen');

    // Получаем выбранную дату
    const selectedDate = day.dataset.date;

    // Загружаем фильмы и сеансы для выбранной даты
    loadMoviesByDate(selectedDate);
  });
});
    function blockPastSeances() {
    const now = new Date();
    document.querySelectorAll('.movie__btn').forEach(btn => {
    const timeStr = btn.dataset.time; // предполагается, что время хранится в data-time
    if (!timeStr) return; // если по каким-то причинам data-time отсутствует
    const [hoursStr, minutesStr] = timeStr.split(':');
    const hours = parseInt(hoursStr);
    const minutes = parseInt(minutesStr);

    const screeningTime = new Date();
    screeningTime.setHours(hours, minutes, 0, 0);

    if (screeningTime < now) {
      btn.disabled = true; // блокируем кнопку
      btn.classList.add('blocked'); // добавляем стиль блокировки
        }
    });
    }
});
