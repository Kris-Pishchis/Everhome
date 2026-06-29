document.addEventListener('DOMContentLoaded', () => {
    const acceptButtons = document.querySelectorAll('.AcceptDealBtn');

    acceptButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const dealId = this.getAttribute('data-deal-id');
            const card = this.closest('.CardDeal'); // Находим саму карточку сделки

            // Блокируем кнопку от повторных кликов во время запроса
            this.disabled = true;
            this.innerText = 'Загрузка...';

            // Отправляем ID сделки на сервер
            fetch('database_php/chengeStatusDeal.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `deal_id=${dealId}`
            })
            .then(response => response.json()) // Ожидаем от PHP ответ в формате JSON
            .then(data => {
                if (data.success) {
                    // 1. Меняем статус на экране на "В работе" (или ваш текст)
                    const statusSpan = card.querySelector('.CardImageDeal span');
                    if (statusSpan) statusSpan.innerText = 'В работе';

                    // 2. Меняем саму кнопку на красивое уведомление
                    this.outerHTML = '<span class="AcceptedText" style="color: green; font-weight: bold;">Принято</span>';
                } else {
                    alert('Ошибка: ' + data.error);
                    this.disabled = false;
                    this.innerText = 'Принять';
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                alert('Произошла ошибка при отправке запроса.');
                this.disabled = false;
                this.innerText = 'Принять';
            });
        });
    });
});
