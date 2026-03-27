const inputField = document.getElementById('itemInput');
const addBtn = document.getElementById('addBtn');
const sortBtn = document.getElementById('sortBtn');
const itemList = document.getElementById('itemList');
const DeleteBtn = document.getElementById('Deletebtn');
const errorMsg = document.getElementById('errorMsg');

inputField.addEventListener("focus", () => {
    showError("")
})
function addItem() {
    const value = inputField.value.trim();

    if (value === "") {
        showError("Поле не може бути порожнім");
        return;
    }

    showError("");

    const li = document.createElement('li');
    li.textContent = value;
    li.title = "Натисніть, щоб видалити";

    li.addEventListener('click', function() {
        this.remove();
    });

    itemList.appendChild(li);

    inputField.value = "";
    inputField.focus();
}

function sortList() {
    const items = Array.from(itemList.getElementsByTagName('li'));
    
    if (items.length < 2) return;

    items.sort((a, b) => a.textContent.localeCompare(b.textContent, 'uk'));

    itemList.innerHTML = "";
    items.forEach(item => itemList.appendChild(item));
}

function showError(message) {
    errorMsg.textContent = message;
    inputField.style.borderColor = message ? "red" : "ти не цейво тут";
}

addBtn.addEventListener('click', addItem);

window.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') {
        addItem();
    }
});

sortBtn.addEventListener('click', sortList);

inputField.addEventListener('input', () => {
    if (errorMsg.textContent) showError("");
});