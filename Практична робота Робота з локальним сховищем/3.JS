document.addEventListener('DOMContentLoaded', () => {
    const countDisplay = document.getElementById('visit-count');
    const tableBody = document.querySelector('#history-table tbody');
    const resetBtn = document.getElementById('reset-btn');

    let visitHistory = JSON.parse(localStorage.getItem('visitHistory')) || [];

    const logNewVisit = () => {
        const now = new Date();
        const timestamp = now.toLocaleString('uk-UA', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });

        visitHistory.push(timestamp);
        localStorage.setItem('visitHistory', JSON.stringify(visitHistory));
    };

    const updateUI = () => {
        countDisplay.textContent = visitHistory.length;

        tableBody.innerHTML = '';
        [...visitHistory].reverse().forEach((date, index) => {
            const row = `
                <tr>
                    <td>${visitHistory.length - index}</td>
                    <td>${date}</td>
                </tr>
            `;
            tableBody.insertAdjacentHTML('beforeend', row);
        });
    };

    logNewVisit();
    updateUI();

    resetBtn.addEventListener('click', () => {
        if (confirm('Ви впевнені, що хочете видалити всю історію?')) {
            localStorage.removeItem('visitHistory');
            visitHistory = [];
            updateUI();
        }
    });
});