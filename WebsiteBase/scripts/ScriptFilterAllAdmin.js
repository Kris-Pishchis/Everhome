document.addEventListener('DOMContentLoaded', () => {
    const typeRadios = document.querySelectorAll('input[name="type_filter"]');
    const statusRadios = document.querySelectorAll('input[name="status_filter"]');

    function filterCards() {
        const selectedTypeRadio = document.querySelector('input[name="type_filter"]:checked');
        const selectedTypeId = selectedTypeRadio ? selectedTypeRadio.value : 'all';

        const selectedStatusRadio = document.querySelector('input[name="status_filter"]:checked');
        const selectedStatusId = selectedStatusRadio ? selectedStatusRadio.value : 'all';

        const cards = document.querySelectorAll('.CardDeal');

        cards.forEach(card => {
            const cardTypeId = card.dataset.typeId || card.dataset.type;
            const cardStatusId = card.dataset.statusId || card.dataset.status;

            const matchType = (selectedTypeId === 'all' || String(cardTypeId) === String(selectedTypeId));
            
            const matchStatus = (selectedStatusId === 'all' || String(cardStatusId) === String(selectedStatusId));

            if (matchType && matchStatus) {
                card.style.setProperty('display', 'flex', 'important'); 
            } else {
                card.style.setProperty('display', 'none', 'important');
            }
        });
    }

    typeRadios.forEach(radio => {
        radio.addEventListener('change', filterCards);
    });

    statusRadios.forEach(radio => {
        radio.addEventListener('change', filterCards);
    });

    filterCards();
});
