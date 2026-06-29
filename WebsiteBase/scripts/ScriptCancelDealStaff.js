document.addEventListener('DOMContentLoaded', () => {
    const acceptButtons = document.querySelectorAll('.СancelDeal');

    acceptButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const dealId = this.getAttribute('data-deal-id');
            const card = this.closest('.CardDeal'); // Находим саму карточку сделки

            // Блокируем кнопку от повторных кликов во время запроса
            this.disabled = true;
            this.innerText = 'Загрузка...';

            // Отправляем ID сделки на сервер
            fetch('database_php/cancelDealStaff.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `deal_id=${dealId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const statusSpan = card.querySelector('.CardImageDeal span');
                    if (statusSpan) statusSpan.innerText = 'Отменено';

                    this.outerHTML = '<span class="AcceptedText" style="color: green; font-weight: bold;">Отменено</span>';
                } else {
                    alert('Ошибка: ' + data.error);
                    this.disabled = false;
                    this.innerText = 'Отменить';
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                alert('Произошла ошибка при отправке запроса.');
                this.disabled = false;
                this.innerText = 'Отменить';
            });
        });
    });
});
