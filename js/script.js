// script.js
document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');

    const showRegisterLink = document.getElementById('showRegisterLink');
    const showLoginLink = document.getElementById('showLoginLink');

    const loginMessage = document.getElementById('loginMessage');
    const registerMessage = document.getElementById('registerMessage');

    // Переключение форм
    showRegisterLink.addEventListener('click', (e) => {
      e.preventDefault();
      loginForm.classList.remove('active');
      registerForm.classList.add('active');
      clearMessages();
    });

    showLoginLink.addEventListener('click', (e) => {
      e.preventDefault();
      registerForm.classList.remove('active');
      loginForm.classList.add('active');
      clearMessages();
    });

    function clearMessages() {
      loginMessage.textContent = '';
      registerMessage.textContent = '';
    }

    // Регистрация
    registerForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      registerMessage.textContent = 'Загрузка...';

      const data = {
        email: document.getElementById('regEmail').value.trim(),
        username: document.getElementById('regUsername').value.trim(),
        password: document.getElementById('regPassword').value,
        confirm: document.getElementById('regConfirmPassword').value
      };

      try {
        const res = await fetch('register.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        });
        const json = await res.json();
        registerMessage.style.color = json.success ? 'green' : '#d32f2f';
        registerMessage.textContent = json.message;
        if (json.success) {
          // После успешной регистрации — переключить на логин
          setTimeout(() => {
            registerForm.classList.remove('active');
            loginForm.classList.add('active');
            // Очистка формы регистрации
            document.getElementById('regEmail').value = '';
            document.getElementById('regUsername').value = '';
            document.getElementById('regPassword').value = '';
            document.getElementById('regConfirmPassword').value = '';
          }, 800);
        }
      } catch (err) {
        registerMessage.style.color = '#d32f2f';
        registerMessage.textContent = 'Ошибка соединения';
      }
    });

    // Вход
    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      loginMessage.textContent = 'Загрузка...';

      const data = {
        login: document.getElementById('loginEmailOrUsername').value.trim(),
        password: document.getElementById('loginPassword').value
      };

      try {
        const res = await fetch('login.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        });
        const json = await res.json();
        loginMessage.style.color = json.success ? 'green' : '#d32f2f';
        loginMessage.textContent = json.message;
        if (json.success) {
          // Перенаправление на dashboard после успешного входа
          setTimeout(() => {
            window.location.href = 'dashboard.php';
          }, 800);
        }
      } catch (err) {
        loginMessage.style.color = '#d32f2f';
        loginMessage.textContent = 'Ошибка соединения';
      }
    });
});