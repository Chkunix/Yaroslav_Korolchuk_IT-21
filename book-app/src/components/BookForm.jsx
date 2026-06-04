import React, { useState } from 'react';

const BookForm = ({ onAddBook }) => {
  const [title, setTitle] = useState('');
  const [author, setAuthor] = useState('');
  const [year, setYear] = useState('');
  const [error, setError] = useState('');

  const handleSubmit = (e) => {
    e.preventDefault();
    if (!title.trim() || !author.trim() || !year.trim()) {
      setError('Усі поля повинні бути заповнені!');
      return;
    }
    onAddBook({ title, author, year });
    setTitle(''); setAuthor(''); setYear(''); setError('');
  };

  return (
    <form onSubmit={handleSubmit} style={{ margin: '20px 0', padding: '15px', border: '1px solid #ddd', borderRadius: '5px' }}>
      <h3>Додати нову книгу</h3>
      {error && <p style={{ color: 'red' }}>{error}</p>}
      <input type="text" placeholder="Назва" value={title} onChange={e => setTitle(e.target.value)} style={{ width: '100%', padding: '8px', marginBottom: '10px' }} />
      <input type="text" placeholder="Автор" value={author} onChange={e => setAuthor(e.target.value)} style={{ width: '100%', padding: '8px', marginBottom: '10px' }} />
      <input type="number" placeholder="Рік" value={year} onChange={e => setYear(e.target.value)} style={{ width: '100%', padding: '8px', marginBottom: '15px' }} />
      <button type="submit" style={{ padding: '10px 15px', background: '#28a745', color: 'white', border: 'none', cursor: 'pointer', width: '100%' }}>Додати</button>
    </form>
  );
};

export default BookForm;