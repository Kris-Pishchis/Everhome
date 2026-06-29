document.addEventListener('DOMContentLoaded', () => {
    const typeInputs = document.querySelectorAll('input[name="type_filter"]');
    const homeCards = document.querySelectorAll('.home-card');

    function filterByHomeType() {
        const activeInput = document.querySelector('input[name="type_filter"]:checked');
        if (!activeInput) return;

        const selectedType = activeInput.value;

        homeCards.forEach(card => {
            if (selectedType === 'all' || card.dataset.type === selectedType) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    typeInputs.forEach(input => {
        input.addEventListener('change', filterByHomeType);
    });
});
