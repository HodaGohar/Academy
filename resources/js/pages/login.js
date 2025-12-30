import { login } from '../services/authService.js';

const form = document.getElementById('loginForm');
const emailInput = document.getElementById('LoginEmail');
const passInput = document.getElementById('LoginPassword');
const errorBox = document.getElementById('loginError');

function clearErrors() {
    [emailInput, passInput].forEach(el => el.classList.remove('input-err'));
    errorBox.classList.add('hidden', 'opacity-0');
}

function showFormError(msg) {
    [emailInput, passInput].forEach(el => el.classList.add('input-err'));

    errorBox.textContent = msg;
    errorBox.classList.remove('hidden', 'opacity-0');
    errorBox.classList.add('opacity-100');

    setTimeout(() => {
        errorBox.classList.replace('opacity-100', 'opacity-0');
        setTimeout(() => errorBox.classList.add('hidden'), 300);
    }, 4000);
}

if (form) {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors();

        try {
            await login(emailInput.value.trim(), passInput.value.trim());
            window.location.href = '/';
        } catch (err) {
            const msg = err?.response?.data?.message || 'خطأ فى تسجيل الدخول';
            showFormError(msg);
        }
    });
}
