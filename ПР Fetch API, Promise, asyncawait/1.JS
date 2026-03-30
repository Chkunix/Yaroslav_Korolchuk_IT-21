const userList = document.getElementById('user-list');
const errorMessage = document.getElementById('error-message');

fetch('https://jsonplaceholder.typicode.com/users')
    .then(response => {
        if (!response.ok) {
            throw new Error('Помилка мережі');
        }
        return response.json();
    })
    .then(users => {
        const html = users.map(user => `
            <li>
                <strong>${user.name}</strong> — ${user.email}
            </li>
        `).join('');

        userList.innerHTML = html;
    })
    .catch(error => {
        errorMessage.textContent = 'Помилка завантаження';
        console.error('Деталі помилки:', error);
    });