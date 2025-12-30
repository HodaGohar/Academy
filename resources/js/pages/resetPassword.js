import { resetPassword } from '../services/authService.js';

const form = document.getElementById('resetPasswordForm');
const password = document.getElementById('Password');
const confirm = document.getElementById('ConfirmPassword');

function clearErrors() {
    [password, confirm].forEach(el => el.classList.remove('input-err'));
    errorBox.classList.add('hidden', 'opacity-0');
}

function showErr(msg, fields = []) {
    fields.forEach(el => el.classList.add('input-err'));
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

        if (password.value !== confirm.value) {
            return showErr('كلمة السر وتأكيدها غير متطابقين', [password, confirm]);
        }

        try {
            const payload = {
                password: password.value,
                'confirm-password': confirm.value,
                type: type.value,
            };

            const res = await resetPassword(payload);
            if (res.success) {
                window.location.href = '/login';
            }

        } catch (err) {
            const msg = err?.response?.data?.message || 'فشل إعادة تعين كلمة السر';
            showErr(msg, [email, password]);
        }
    });
}
