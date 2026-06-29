document.addEventListener('DOMContentLoaded', () => {
    const filterInputs = document.querySelectorAll('input[name="status_filter"]');
    const dealCards = document.querySelectorAll('.deal-card');

    function filterDeals() {
        const activeInput = document.querySelector('input[name="status_filter"]:checked');
        if (!activeInput) return;

        const selectedStatusId = activeInput.value;

        dealCards.forEach(card => {
            if (card.dataset.statusId === selectedStatusId) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    filterInputs.forEach(input => {
        input.addEventListener('change', filterDeals);
    });

    filterDeals();
});
