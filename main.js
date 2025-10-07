// main.js
document.addEventListener('DOMContentLoaded', () => {
  const reg = document.getElementById('registerForm');
  if (reg) {
    reg.addEventListener('submit', (e) => {
      const p = reg.querySelector('input[name="password"]').value;
      if (p.length < 6) {
        e.preventDefault();
        alert('Password must be at least 6 characters.');
      }
    });
  }

  const login = document.getElementById('loginForm');
  if (login) {
    login.addEventListener('submit', (e) => {
      const p = login.querySelector('input[name="password"]').value;
      if (p.trim() === '') {
        e.preventDefault();
        alert('Enter password.');
      }
    });
  }

  const contact = document.getElementById('contactForm');
  if (contact) {
    contact.addEventListener('submit', (e) => {
      e.preventDefault();
      alert('Thanks! This demo contact form does not send messages yet.');
    });
  }
});
