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


closeButton.addEventListener('click', () => {
    modal.classList.remove('active');
});

modal.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.classList.remove('active');
    }
});

document.body.addEventListener('click', (event) => {
    const editBtn = event.target.closest('.edit-btn');
    if (!editBtn) return;

    const sliderContainer = document.getElementById('imges_home_list');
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
            console.log(imgName);
        });
    } else {
        sliderContainer.innerHTML = '<div class="slide"><img src="img/287106.jpg" alt="Нет фото"></div>';
    }

    function updateOptionalField(blockId, textElement, value, unitText = '') {
        const block = document.getElementById(blockId);
        if (!block || !textElement) return;

        if (!value || value === '' || value === 'null' || value === '0' || value == 0) {
            block.style.display = 'none';
            textElement.textContent = '';
        } else {
            block.style.display = 'flex'; 
            textElement.textContent = `${value} ${unitText}`.trim();
        }
    }

    idDeal.value = editBtn.dataset.iddeal;
    typeHome.textContent = editBtn.dataset.typehome;
    addressHome.textContent = editBtn.dataset.address;
    dateDeal.textContent = editBtn.dataset.date;
    squareHome.textContent = editBtn.dataset.square;
    squareland.textContent = editBtn.dataset.squareland;
    countFroolHome.textContent = editBtn.dataset.countfloor;
    froolHome.textContent= editBtn.dataset.floor;
    roomHome.textContent = editBtn.dataset.room;
    staffDeal.textContent  = editBtn.dataset.staff;
    typeDeal.textContent = editBtn.dataset.type;
    statusDeal.textContent= editBtn.dataset.status;
    sumDeal.textContent = editBtn.dataset.price;
    clientDeal.textContent = editBtn.dataset.client;

    const cancelBtn = document.getElementById('cancel_deal_btn');

    updateOptionalField('block_square_home', squareHome, editBtn.dataset.square, 'м²');
    updateOptionalField('block_square_land', squareland, editBtn.dataset.squareland, 'соток');
    updateOptionalField('block_count_frool_home', countFroolHome, editBtn.dataset.countfloor, 'этажей');
    updateOptionalField('block_frool_home', froolHome, editBtn.dataset.floor, 'этаж');
    updateOptionalField('block_room_home', roomHome, editBtn.dataset.room, '');


    if (cancelBtn) {
        const statusText = editBtn.dataset.status;
        if (statusText === 'В обработке' || statusText === 'Отправлена') {
            cancelBtn.style.display = 'flex';
        } else {
            cancelBtn.style.display = 'none';
        }
    }

    goToSlide(0);
    
    modal.classList.add('active');
});


