async function fetchAndDisplayPosts() {
    const container = document.getElementById('posts-container');
    const url = 'https://jsonplaceholder.typicode.com/posts';

    try {
        const response = await fetch(url);

        if (!response.ok) {
            throw new Error(`Помилка сервера: ${response.status}`);
        }

        const posts = await response.json();

        container.innerHTML = '';

        posts.forEach(post => {
            const postElement = document.createElement('div');
            postElement.classList.add('post');

            postElement.innerHTML = `
                <h2>${post.title}</h2>
                <p>${post.body}</p>
            `;

            container.appendChild(postElement);
        });

    } catch (error) {
        console.error("Виникла помилка:", error);
        container.innerHTML = `
            <div class="error">
                На жаль, не вдалося завантажити пости. <br>
                Опис помилки: ${error.message}
            </div>
        `;
    }
}

fetchAndDisplayPosts();