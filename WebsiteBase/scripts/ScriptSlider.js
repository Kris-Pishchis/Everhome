// Находим контейнер со слайдами
    const slides = document.querySelector('.ImgesHomeSlider');

    // Определяем количество слайдов
    const slideCount = document.querySelectorAll('.slide').length;

    // Находим кнопки «Назад» и «Вперёд»
    const prevButton = document.querySelector('.prev');
    const nextButton = document.querySelector('.next');

    let currentIndex = 0; // Переменная для хранения текущего слайда

    // Функция смены слайдов
    function goToSlide(index) {
    // Считаем актуальное количество слайдов прямо СЕЙЧАС
        const activeSlideCount = document.querySelectorAll('.slide').length;
        
        // Если картинок вообще нет или она всего одна — прячем обе стрелки и выходим
        if (activeSlideCount <= 1) {
            if (prevButton) prevButton.style.display = 'none';
            if (nextButton) nextButton.style.display = 'none';
            if (slides) slides.style.transform = 'translateX(0)';
            return;
        }

        // Защита от выхода за границы массива слайдов
        if (index < 0) index = 0;
        if (index >= activeSlideCount) index = activeSlideCount - 1;

        currentIndex = index; // Запоминаем новый индекс
        slides.style.transform = `translateX(${-index * 100}%)`; // Двигаем ленту

        // ЛОГИКА ИСЧЕЗНОВЕНИЯ СТРЕЛОЧЕК:
        
        // Если мы на первом слайде (индекс 0) — прячем левую стрелку, иначе показываем
        if (currentIndex === 0) {
            prevButton.style.display = 'none';
        } else {
            prevButton.style.display = 'flex'; // или 'block', смотря как они стилизованы
        }

        // Если мы на последнем слайде — прячем правую стрелку, иначе показываем
        if (currentIndex === activeSlideCount - 1) {
            nextButton.style.display = 'none';
        } else {
            nextButton.style.display = 'flex';
        }
    }

    // Добавляем обработчик клика для кнопки «Назад»
    prevButton.addEventListener('click', () => {
        goToSlide(currentIndex - 1);
    });

    // Добавляем обработчик клика для кнопки «Вперёд»
    nextButton.addEventListener('click', () => {
        goToSlide(currentIndex + 1);
    });

    // Устанавливаем первый активный слайд при загрузке страницы
    goToSlide(0);