const loginModal = document.getElementById('loginModal');
const registerModal = document.getElementById('registerModal');
const openLoginBtn = document.getElementById('openLoginBtn');
const openRegisterBtn = document.getElementById('openRegisterBtn');
const closeBtns = document.querySelectorAll('.modal-close');
const switchToRegister = document.getElementById('switchToRegisterFromLogin');
const switchToLogin = document.getElementById('switchToLoginFromRegister');

function openModal(modal) { if (modal) modal.classList.add('active'); }
function closeModal(modal) { if (modal) modal.classList.remove('active'); }

if (openLoginBtn) openLoginBtn.addEventListener('click', (e) => { e.preventDefault(); openModal(loginModal); });
if (openRegisterBtn) openRegisterBtn.addEventListener('click', (e) => { e.preventDefault(); openModal(registerModal); });
closeBtns.forEach(btn => btn.addEventListener('click', () => { closeModal(loginModal); closeModal(registerModal); }));
window.addEventListener('click', (e) => { if (e.target === loginModal) closeModal(loginModal); if (e.target === registerModal) closeModal(registerModal); });
if (switchToRegister) switchToRegister.addEventListener('click', (e) => { e.preventDefault(); closeModal(loginModal); openModal(registerModal); });
if (switchToLogin) switchToLogin.addEventListener('click', (e) => { e.preventDefault(); closeModal(registerModal); openModal(loginModal); });

// Роли в регистрации (визуально)
const roleOptions = document.querySelectorAll('.role-option');
roleOptions.forEach(opt => {
    opt.addEventListener('click', () => {
        roleOptions.forEach(o => o.classList.remove('active'));
        opt.classList.add('active');
    });
});
// Google и forgot link (демо)
document.querySelectorAll('.google-btn').forEach(btn => btn.addEventListener('click', () => alert('Вход через Google (демо)')));
document.querySelectorAll('.forgot-link').forEach(link => link.addEventListener('click', (e) => { e.preventDefault(); alert('Восстановление пароля'); }));