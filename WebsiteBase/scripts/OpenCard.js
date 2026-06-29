const modal = document.getElementById('propertyModal');
const closeButton = document.getElementById('closeCardBtn');

closeButton.addEventListener('click', () => {
    modal.classList.remove('active');
});

modal.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.classList.remove('active');
    }
});

document.body.addEventListener('click', (event) => {
    const editBtn = event.target.closest('.btn');
    if (!editBtn) return;

    modal.classList.add('active');
});

function openWindowDealBegin() {
    const openButtonsW = document.querySelectorAll('.SellBtnProperty');
    const closeButtonsW = document.querySelector('.CloseWindowBeginDealBtn');
    const WindowDeal = document.querySelector('.WindowDealBegin');
    const hiddenInputId = document.getElementById('modalHomeId');

    openButtonsW.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();

            const homeId = button.getAttribute('data-home-id');
            if (hiddenInputId) {
                hiddenInputId.value = homeId;
            }
            WindowDeal.classList.add('active');
        });
    });

    closeButtonsW.addEventListener('click', () => {
        WindowDeal.classList.remove('active');
    });

    WindowDeal.addEventListener('click', (e) => {
        if (e.target === WindowDeal) {
            WindowDeal.classList.remove('active');
        }
    });
}