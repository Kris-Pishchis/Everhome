
let uploadedFilesArray = []; // Массив для картинок

document.getElementById('avatar').addEventListener('change', function(event) {
    const container = document.getElementById('imagesContainer');
    const files = Array.from(event.target.files);

    files.forEach(file => {
      if (!file.type.startsWith('image/')) return;

      const fileId = Symbol('fileId');
      file.id = fileId; 
      
      //добавление в массив
      uploadedFilesArray.push(file);

      //создание контейнера для картника + крестик
      const wrapper = document.createElement('div');
      wrapper.className = 'img-wrapper';

      //создание картинки в html
      const imgUrl = URL.createObjectURL(file);
      const img = document.createElement('img');
      img.src = imgUrl;
      img.alt = "Изображение недвижимости";
      img.name = "img_home_client";
      img.className = "imgitemprop";

      //создание крестика в html
      const deleteBtn = document.createElement('button');
      deleteBtn.className = 'delete-btn';
      deleteBtn.innerHTML = '×';
      deleteBtn.type = 'button';

      //для удаления при нажании на крестик из массива и из html
      deleteBtn.addEventListener('click', function() {
        uploadedFilesArray = uploadedFilesArray.filter(f => f.id !== fileId);
        
        wrapper.remove();
        
        URL.revokeObjectURL(imgUrl);
      });

      wrapper.appendChild(img);
      wrapper.appendChild(deleteBtn);
      container.appendChild(wrapper);
  });
  
  event.target.value = ''; 
});

// Находим форму (укажите правильный ID или класс вашей формы)
const form = document.querySelector('form'); 

if (form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault(); // Запрещаем стандартную отправку страницы

        // 1. Собираем все обычные текстовые поля формы (цена, улица, логин и т.д.)
        const formData = new FormData(form);

        // 2. Очищаем из отправки пустой дефолтный аватар, чтобы он не мешал
        formData.delete('avatar[]');

        // 3. ДОБАВЛЯЕМ НАШ МАССИВ КАРТИНОК (включая только те, что не были удалены крестиком)
        uploadedFilesArray.forEach(file => {
            formData.append('avatar[]', file); 
        });

        // 4. Отправляем всё это дело в PHP через Fetch API
        fetch(form.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text()) // Получаем ответ от сервера
        .then(data => {
            // Перенаправляем пользователя в кабинет, как это делал PHP
            window.location.href = 'Property.php'; 
        })
        .catch(error => {
            console.error('Ошибка отправки:', error);
            alert('Не удалось сохранить данные.');
        });
    });
}
