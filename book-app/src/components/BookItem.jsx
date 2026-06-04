import React from 'react';

const BookItem = ({ book, onDelete }) => {
  return (
    <div style={{ border: '1px solid #ccc', padding: '10px', margin: '10px 0', borderRadius: '4px', display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
      <div>
        <h4>📖 {book.title}</h4>
        <p><strong>Автор:</strong> {book.author}</p>
        <p><strong>Рік:</strong> {book.year}</p>
      </div>
      <button 
        onClick={() => onDelete(book.id)} 
        style={{ background: '#dc3545', color: 'white', border: 'none', padding: '8px 12px', cursor: 'pointer', borderRadius: '4px' }}
      >
        Видалити
      </button>
    </div>
  );
};

export default BookItem;