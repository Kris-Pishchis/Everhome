const modal = document.getElementById('propertyModal');
const form = modal.querySelector('form') || modal;
const closeButton = document.getElementById('closeCardBtn');
const saveBtn = modal.querySelector('.BuyBtn') || modal.querySelector('button[type="submit"]');

const idInput = document.getElementById('StaffId');
const idRole = document.getElementById('StaffRole');
const FistNameInput = document.getElementById('StaffFistName');
const NameInput = document.getElementById('StaffName');
const FatherNameInput = document.getElementById('StaffFatherName');
const MailInput = document.getElementById('StaffMail');
const TelephoneInput = document.getElementById('StaffTelephone');
const CommisoionInput = document.getElementById('StaffCommisoion');
const LoginInput = document.getElementById('StaffLogin');
const PasswordInput = document.getElementById('StaffPassword');

closeButton.addEventListener('click', () => {
    modal.classList.remove('active');
});

modal.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.classList.remove('active');
    }
});

document.querySelector('.AddStaffBtn').addEventListener('click', () => {
    idInput.value = '';
    idRole.value = '';
    FistNameInput.value = '';
    NameInput.value = '';
    FatherNameInput.value = '';
    MailInput.value = '';
    TelephoneInput.value = '';
    CommisoionInput.value = '';
    LoginInput.value = '';
    PasswordInput.value = '';

    if(saveBtn) saveBtn.textContent = 'Сохранить'; 
    
    modal.classList.add('active');
});

document.body.addEventListener('click', (event) => {
    const editBtn = event.target.closest('.edit-btn');
    if (!editBtn) return;

    idInput.value = editBtn.dataset.id;
    idRole.value = editBtn.dataset.role;
    FistNameInput.value = editBtn.dataset.firstname;
    NameInput.value = editBtn.dataset.name;
    FatherNameInput.value = editBtn.dataset.fath;
    MailInput.value = editBtn.dataset.mail;
    TelephoneInput.value = editBtn.dataset.tele;
    CommisoionInput.value  = editBtn.dataset.comm;
    LoginInput.value  = editBtn.dataset.login;
    PasswordInput.value  = '';

    if(saveBtn) saveBtn.textContent = 'Обновить данные';

    modal.classList.add('active');
});

