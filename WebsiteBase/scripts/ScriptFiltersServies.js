document.addEventListener('DOMContentLoaded', () => {

    const typeRadios = document.querySelectorAll('input[name="property_type"]');
    const priceFromInput = document.getElementById('price_from');
    const priceToInput = document.getElementById('price_to');
    const streetSelect = document.getElementById('street');

    const searchInput = document.getElementById('search_input');

    function filterDeals() {
        const selectedRadio = document.querySelector('input[name="property_type"]:checked');
        const selectedType = selectedRadio ? selectedRadio.value : 'all';
        
        const priceFrom = parseFloat(priceFromInput.value) || 0;
        const priceTo = parseFloat(priceToInput.value) || Infinity; 
        
        const selectedStreet = streetSelect ? streetSelect.value : 'all';

        const searchQuery = searchInput ? searchInput.value.trim().toLowerCase() : '';

        const cards = document.querySelectorAll('.CardServ');

        cards.forEach(card => {
            const cardType = card.dataset.type || '';
            const cardStreet = card.dataset.street || '';
            const cardPrice = parseFloat(card.dataset.price) || 0;

            const cardTitleText = card.querySelector('h3') ? card.querySelector('h3').textContent.toLowerCase() : '';
            const cardAddressText = card.querySelector('.addressServ') ? card.querySelector('.addressServ').textContent.toLowerCase() : '';

            const matchType = (selectedType === 'all' || cardType === selectedType);
            const matchPrice = (cardPrice >= priceFrom && cardPrice <= priceTo);
            const matchStreet = (selectedStreet === 'all' || cardStreet === selectedStreet);

            const matchSearch = searchQuery === '' || 
                                cardTitleText.includes(searchQuery) || 
                                cardAddressText.includes(searchQuery);
            if (matchType && matchPrice && matchStreet && matchSearch) {
                card.style.setProperty('display', 'block', 'important'); 
                
            } else {
                card.style.setProperty('display', 'none', 'important');
            }
        });
    }

    // Навешиваем обработчики событий на изменения в фильтрах
    typeRadios.forEach(radio => radio.addEventListener('change', filterDeals));
    if (priceFromInput) priceFromInput.addEventListener('input', filterDeals);
    if (priceToInput) priceToInput.addEventListener('input', filterDeals);
    if (streetSelect) streetSelect.addEventListener('change', filterDeals);

    if (searchInput) {
        searchInput.addEventListener('input', filterDeals);
    }
});
