const items = [
  { name: "Яблуко", date: new Date('2077-01-01') },
  { name: "Банан", date: new Date('2077-03-15') },
  { name: "Вишня", date: new Date('2077-12-20') },
  { name: "Груша", date: new Date('2077-02-10') }
];

const input = document.getElementById('searchInput');
const select = document.getElementById('sortSelect');
const list = document.getElementById('itemList');
const noResults = document.getElementById('noResults');

function render(data) {
  list.innerHTML = '';
  
  if (data.length === 0) {
    noResults.style.display = 'block';
    return;
  }
  
  noResults.style.display = 'none';
  
  data.forEach(item => {
    const li = document.createElement('li');
    li.textContent = `${item.name} (додано: ${item.date.toLocaleDateString()})`;
    list.appendChild(li);
  });
}

function updateList() {
  const searchText = input.value.toLowerCase();
  const sortType = select.value;

  let filtered = items.filter(item => 
    item.name.toLowerCase().includes(searchText)
  );

  if (sortType === 'az') {
    filtered.sort((a, b) => a.name.localeCompare(b.name));
  } else if (sortType === 'date') {
    filtered.sort((a, b) => b.date - a.date);
  }

  render(filtered);
}

input.addEventListener('input', updateList);
select.addEventListener('change', updateList); 

render(items);