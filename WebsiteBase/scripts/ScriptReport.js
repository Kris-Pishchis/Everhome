document.addEventListener('DOMContentLoaded', () => {
    const generateBtn = document.getElementById('generateReportBtn');
    const reportModal = document.getElementById('reportModal');
    const closeReportBtn = document.getElementById('closeReportBtn');

    if (generateBtn && reportModal) {
        generateBtn.addEventListener('click', () => {
            const allCards = document.querySelectorAll('.CardDeal, .home-card');
            const visibleCards = Array.from(allCards).filter(card => card.style.display !== 'none');

            let totalSum = 0;
            let totalCount = visibleCards.length;
            let typeStats = {};

            visibleCards.forEach(card => {
                const price = parseFloat(card.dataset.price) || 0;
                totalSum += price;

                const typeName = card.dataset.typeText || card.querySelector('h3')?.textContent.split(',')[0] || 'Другое';
                
                if (!typeStats[typeName]) {
                    typeStats[typeName] = { count: 0, sum: 0 };
                }
                typeStats[typeName].count += 1;
                typeStats[typeName].sum += price;
            });

            const averageSum = totalCount > 0 ? Math.round(totalSum / totalCount) : 0;

            const formatter = new Intl.NumberFormat('ru-RU', { style: 'currency', currency: 'RUB', maximumFractionDigits: 0 });

            document.getElementById('report_total_count').textContent = totalCount;
            document.getElementById('report_total_sum').textContent = formatter.format(totalSum);
            document.getElementById('report_average_sum').textContent = formatter.format(averageSum);

            const tableBody = document.getElementById('report_types_table_body');
            tableBody.innerHTML = '';

            if (totalCount === 0) {
                tableBody.innerHTML = '<tr><td colspan="3" style="text-align:center; color:#666;">Нет данных для анализа</td></tr>';
            } else {
                for (const [typeName, data] of Object.entries(typeStats)) {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td style="font-weight: 500;">${typeName}</td>
                        <td>${data.count}</td>
                        <td class="text-green">${formatter.format(data.sum)}</td>
                    `;
                    tableBody.appendChild(row);
                }
            }

            reportModal.classList.add('active');
        });
    }

    if (closeReportBtn) {
        closeReportBtn.addEventListener('click', () => reportModal.classList.remove('active'));
    }
    if (reportModal) {
        reportModal.addEventListener('click', (e) => {
            if (e.target === reportModal) reportModal.classList.remove('active');
        });
    }
});
