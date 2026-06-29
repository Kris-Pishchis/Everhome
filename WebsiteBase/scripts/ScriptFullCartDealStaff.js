const modal = document.getElementById('propertyModal');
const form = modal.querySelector('form') || modal;
const closeButton = document.getElementById('closeCardBtn');

const idDeal = document.getElementById('id_deal');
const listHome = document.getElementById('imges_home_list');
const typeHome = document.getElementById('type_home');
const addressHome = document.getElementById('address_home');
const dateDeal = document.getElementById('data_deal');
const squareHome = document.getElementById('square_home');
const squareland = document.getElementById('square_land');
const countFroolHome = document.getElementById('count_frool_home');
const froolHome = document.getElementById('frool_home');
const roomHome = document.getElementById('room_home');
const staffDeal = document.getElementById('staff_deal');
const typeDeal = document.getElementById('type_deal');
const statusDeal = document.getElementById('status_deal');
const sumDeal = document.getElementById('sum_deal');
const clientDeal = document.getElementById('client_deal');

if (closeButton) {
    closeButton.addEventListener('click', () => { modal.classList.remove('active'); });
}

if (modal) {
    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.classList.remove('active');
    });
}

document.body.addEventListener('click', (event) => {
    const editBtn = event.target.closest('.edit-btn');
    if (!editBtn) return;

    const sliderContainer = document.getElementById('imges_home_list');
    if (sliderContainer) {
        sliderContainer.innerHTML = '';
        const imagesRaw = editBtn.dataset.images || '';
        const images = imagesRaw ? imagesRaw.split(',') : [];
        const validImages = images.map(img => img.trim()).filter(img => img !== '');
        
        if (validImages.length > 0) {
            validImages.forEach(imgName => {
                const slide = document.createElement('div');
                slide.className = 'slide';
                slide.innerHTML = `<img src="${imgName}" alt="Недвижимость">`;
                sliderContainer.appendChild(slide);
            });
        } else {
            sliderContainer.innerHTML = '<div class="slide"><img src="img/287106.jpg" alt="Нет фото"></div>';
        }
    }

    // Супер-жесткая функция скрытия с !important и фильтром любого мусора
    function updateOptionalField(blockId, textElement, value, unitText = '') {
        const block = document.getElementById(blockId);
        if (!block || !textElement) return;

        // Переводим в строку, тримим пробелы и переводим в нижний регистр
        const cleanValue = value ? String(value).trim().toLowerCase() : '';

        // Проверяем вообще все: пустоту, пробелы, текстовые null/undefined/0
        if (!cleanValue || cleanValue === '' || cleanValue === 'null' || cleanValue === 'undefined' || cleanValue === '0' || cleanValue === '0.00') {
            block.style.setProperty('display', 'none', 'important');
            textElement.textContent = '';
        } else {
            block.style.setProperty('display', 'flex', 'important'); 
            textElement.textContent = `${value.trim()} ${unitText}`.trim();
        }
    }

    if (idDeal) idDeal.value = editBtn.dataset.iddeal || '';
    if (typeHome) typeHome.textContent = editBtn.dataset.typehome || '';
    if (addressHome) addressHome.textContent = editBtn.dataset.address || '';
    if (dateDeal) dateDeal.textContent = editBtn.dataset.date || '';
    if (staffDeal) staffDeal.textContent = editBtn.dataset.staff || '';
    if (typeDeal) typeDeal.textContent = editBtn.dataset.type || '';
    if (statusDeal) statusDeal.textContent = editBtn.dataset.status || '';
    if (sumDeal) sumDeal.textContent = editBtn.dataset.price || '';
    if (clientDeal) clientDeal.textContent = editBtn.dataset.client || '';
    const homeId = editBtn.dataset.idhome || '';

    console.log(editBtn.dataset.idhome);

    const cancelBtn = document.getElementById('cancel_deal_btn');
    if (cancelBtn) {
        const statusText = editBtn.dataset.status;
        if (statusText === 'В обработке' || statusText === 'Отклонено') {
            cancelBtn.style.display = 'flex';
        } else {
            cancelBtn.style.display = 'none';
        }
    }

    if (typeof goToSlide === 'function') {
        goToSlide(0);
    }

    updateOptionalField('block_square_home', squareHome, editBtn.dataset.square, 'м²');
    updateOptionalField('block_square_land', squareland, editBtn.dataset.squareland, 'соток');
    updateOptionalField('block_count_frool_home', countFroolHome, editBtn.dataset.countfloor, 'этажей');
    updateOptionalField('block_frool_home', froolHome, editBtn.dataset.floor, 'этаж');
    updateOptionalField('block_room_home', roomHome, editBtn.dataset.room, '');

    const requestsContainer = document.getElementById('buyers_requests_list');
    
    if (requestsContainer) {
        if (!homeId || homeId === 'undefined' || homeId === '') {
            requestsContainer.innerHTML = '<p style="color: red; font-size: 13px;">Ошибка: Не передан ID объекта (data-idhome)</p>';
            console.error("Критическая ошибка: Атрибут data-idhome отсутствует в кликнутой кнопке!");
        } else {
            requestsContainer.innerHTML = '<p style="color: #aaa;">Загрузка заявок...</p>';

            fetch(`database_php/getDealHome.php?home_id=${homeId}`)
                .then(response => {
                    if (!response.ok) throw new Error('Сетевая ошибка при получении данных');
                    return response.json();
                })
                .then(requests => {
                    console.log("Полученные заявки от сервера:", requests); 

                    requestsContainer.innerHTML = '';

                    if (!requests || requests.length === 0) {
                        requestsContainer.innerHTML = '<p style="color: #666;">На этот объект пока нет заявок</p>';
                        return;
                    }

                    requests.forEach(req => {
                        const reqBlock = document.createElement('div');
                        reqBlock.className = 'RequestItem';
                        reqBlock.style.cssText = 'background: rgba(255,255,255,0.02); padding: 15px; border-radius: 8px; margin-bottom: 10px; border: 1px solid rgba(0, 0, 0, 0.15); width: 100%;';

                        let actionFormHtml = '';
                        const statusId = parseInt(req.status_deal_id, 10);

                        if (statusId !== 6 && statusId !== 4) {
                            actionFormHtml = `
                            <form action="database_php/setStatusDeal.php" method="POST" style="display:flex; gap: 2%">
                                <input type="hidden" name="deal_id" value="${req.id}">
                                <button type="submit" name="action" value="approve" class="BuyBtn" style="width: 100%; padding: 6px; font-size: 13px;">Одобрить покупку</button>
                                <button type="submit" name="action" value="cancel" class="BuyBtn" style="width: 100%; padding: 6px; font-size: 13px; margin: 2px;">Отменить</button>
                            </form>
                            `;
                        } else {
                            actionFormHtml = `
                                <div style="text-align: center; padding: 6px; background: rgba(255,255,255,0.05); border-radius: 4px; color: #aaa; font-size: 13px; font-weight: 500;">
                                    🔒 Решение по заявке принято
                                </div>
                            `;
                        }
                        
                        reqBlock.innerHTML = `
                            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                <span style="color: #aaa; font-size: 13px;">Дата:</span>
                                <span style="color: #565656; font-size: 13px;">${req.data || 'Не указана'}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                <span style="color: #aaa; font-size: 13px;">Покупатель:</span>
                                <strong style="color: #565656; font-size: 14px;">${req.client_name || 'Инкогнито'}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                                <span style="color: #aaa; font-size: 13px;">Статус:</span>
                                <span style="color: #e67e22; font-size: 13px;">${req.status_name || 'В обработке'}</span>
                            </div>
                            ${actionFormHtml} 
                        `;
                        requestsContainer.appendChild(reqBlock);
                    });
                })
                .catch(err => {
                    requestsContainer.innerHTML = '<p style="color: red;">Ошибка загрузки заявок</p>';
                    console.error("Ошибка Fetch API:", err);
                });
        }
    }


    if (modal) modal.classList.add('active');
});
