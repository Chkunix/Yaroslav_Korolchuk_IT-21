import React, { useState, useEffect } from 'react';
import Header from './components/Header';
import BookForm from './components/BookForm';
import BookList from './components/BookList';
import Footer from './components/Footer';

const API_URL = 'http://localhost:5000/books';

function App() {
  const [books, setBooks] = useState([]);
  const [isLoading, setIsLoading] = useState(false);
  const [error, setError] = useState(null);

  useEffect(() => {
    const fetchBooks = async () => {
      setIsLoading(true);
      setError(null);
      try {
        const response = await fetch(API_URL);
        if (!response.ok) throw new Error('Не вдалося завантажити дані');
        const data = await response.json();
        setBooks(data);
      } catch (err) {
        setError(err.message);
      } finally {
        setIsLoading(false);
      }
    };
    fetchBooks();
  }, []);

  const handleAddBook = async (newBook) => {
    try {
      const response = await fetch(API_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(newBook),
      });
      if (!response.ok) throw new Error('Помилка при додаванні');
      const createdBook = await response.json();
      setBooks((prev) => [...prev, createdBook]);
    } catch (err) {
      alert(err.message);
    }
  };

  const handleDeleteBook = async (id) => {
    try {
      const response = await fetch(`${API_URL}/${id}`, { method: 'DELETE' });
      if (!response.ok) throw new Error('Помилка при видаленні');
      setBooks((prev) => prev.filter((book) => book.id !== id));
    } catch (err) {
      alert(err.message);
    }
  };

  return (
    <div style={{ maxWidth: '600px', margin: '0 auto', padding: '20px', fontFamily: 'Arial, sans-serif' }}>
      <Header />
      <BookForm onAddBook={handleAddBook} />
      {isLoading && <p style={{ textAlign: 'center' }}>Завантаження...</p>}
      {error && <p style={{ color: 'red' }}>Помилка: {error}</p>}
      {!isLoading && !error && <BookList books={books} onDeleteBook={handleDeleteBook} />}
      <Footer />
    </div>
  );
}

export default App;