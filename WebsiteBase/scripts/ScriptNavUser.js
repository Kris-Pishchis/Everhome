const openButtonsUserNav = document.querySelector('.BtnUserIndex');
const modalUserNav = document.querySelector('.BlokUserCabIndex');

openButtonsUserNav.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation(); 
        
    modalUserNav.classList.toggle('activeBlok');
});

document.addEventListener('click', (e) => {
    if (!modalUserNav.contains(e.target) && !e.target.closest('.BtnUserIndex')) {
        modalUserNav.classList.remove('activeBlok');
    }
});
