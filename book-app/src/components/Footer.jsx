import React from 'react';

const Footer = () => {
  return (
    <footer style={{ marginTop: '20px', padding: '10px', textAlign: 'center', borderTop: '1px solid #ccc' }}>
      <p>&copy; {new Date().getFullYear()} Книжковий Каталог. Всі права захищені.</p>
    </footer>
  );
};

export default Footer;