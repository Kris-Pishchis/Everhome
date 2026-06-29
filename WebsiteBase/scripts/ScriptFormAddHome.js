document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('typeProp');
    
    if (!typeSelect) return; 

    const fieldSquare = document.querySelector('.squareObject');
    const fieldLand = document.querySelector('.squareland');
    const fieldCountFloor = document.querySelector('.countFloor');
    const fieldFloor = document.querySelector('.floor');
    const fieldRooms = document.querySelector('.countRoom');
    
    const inputNumber = document.getElementById('numberObjectInput');
    const inputSquare = document.getElementById('squareObjectInput');

    // Функция, которая скрывает/показывает поле и управляет required
    function toggleField(fieldBlock, isVisible) {
        if (!fieldBlock) return;
        const input = fieldBlock.querySelector('input, textarea');
        
        if (isVisible) {
            fieldBlock.style.display = 'block';
            if (input) input.required = true;
        } else {
            fieldBlock.style.display = 'none';
            if (input) {
                input.required = false;
                input.value = '';
            }
        }
    }

    function updateFormFields() {
        const selectedText = typeSelect.options[typeSelect.selectedIndex].textContent.trim().toLowerCase();

        // 1. Сценарий: Квартиры, Студии, Комнаты, Апартаменты
        if (selectedText.includes('квартир') || selectedText.includes('студи') || selectedText.includes('комнат') || selectedText.includes('апарт')) {
            toggleField(fieldSquare, true);
            toggleField(fieldLand, false);
            toggleField(fieldCountFloor, true);
            toggleField(fieldFloor, true);
            toggleField(fieldRooms, true);
            
            inputNumber.placeholder = 'Номер квартиры';
            inputSquare.placeholder = 'Площадь квартиры, м²';
            if (fieldCountFloor) fieldCountFloor.querySelector('input').placeholder = 'Этажность дома';
        } 
        // 2. Сценарий: Дома, Дачи, Коттеджи, Таунхаусы
        else if (selectedText.includes('дом') || selectedText.includes('дач') || selectedText.includes('котт')) {
            toggleField(fieldSquare, true);
            toggleField(fieldLand, true);
            toggleField(fieldCountFloor, true);
            toggleField(fieldFloor, false);
            toggleField(fieldRooms, true);
            
            inputNumber.placeholder = 'Номер дома';
            inputSquare.placeholder = 'Площадь дома, м²';
            if (fieldCountFloor) fieldCountFloor.querySelector('input').placeholder = 'Количество этажей';
        } 
        // 3. Сценарий: Земельные участки
        else if (selectedText.includes('участ') || selectedText.includes('земл')) {
            toggleField(fieldSquare, false);
            toggleField(fieldLand, true);
            toggleField(fieldCountFloor, false);
            toggleField(fieldFloor, false);
            toggleField(fieldRooms, false);
            
            inputNumber.placeholder = 'Номер участка';
        } 
        // 4. Сценарий: Коммерческая или любой другой тип (показываем базовые поля)
        else {
            toggleField(fieldSquare, true);
            toggleField(fieldLand, false);
            toggleField(fieldCountFloor, true);
            toggleField(fieldFloor, false);
            toggleField(fieldRooms, false);
            
            inputNumber.placeholder = 'Номер объекта';
            inputSquare.placeholder = 'Площадь помещения, м²';
        }
    }
    typeSelect.addEventListener('change', updateFormFields);
    
    updateFormFields();
});
