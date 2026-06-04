import React from 'react';
import BookItem from './BookItem';

const BookList = ({ books, onDeleteBook }) => {
  if (books.length === 0) {
    return <p>Список книг порожній. Додайте першу книгу!</p>;
  }

  return (
    <div>
      <h3>Список книг у базі:</h3>
      {books.map(book => (
        <BookItem key={book.id} book={book} onDelete={onDeleteBook} />
      ))}
    </div>
  );
};

export default BookList;