import { register, getUserTypes } from '../services/authService.js';

const form = document.getElementById('registerForm');
const fname = document.getElementById('fname');
const lname = document.getElementById('lname');
const email = document.getElementById('registerEmail');
const password = document.getElementById('registerPassword');
const confirm = document.getElementById('registerConfirmPassword');
const type = document.getElementById('userType');
const errorBox = document.getElementById('registerError');

function clearErrors() {
    [fname, lname, email, password, confirm, type].forEach(el => {
        if (el) el.classList.remove('input-err');
    });
    errorBox.classList.add('hidden', 'opacity-0');
}

function showErr(msg, fields = []) {
    fields.forEach(el => {
        if (el) el.classList.add('input-err');
    });
    errorBox.textContent = msg;
    errorBox.classList.remove('hidden', 'opacity-0');
    errorBox.classList.add('opacity-100');

    setTimeout(() => {
        errorBox.classList.replace('opacity-100', 'opacity-0');
        setTimeout(() => errorBox.classList.add('hidden'), 300);
    }, 4000);
}

async function loadUserTypes() {
    try {
        const types = await getUserTypes();

        Object.entries(types).forEach(([key, label]) => {
            const option = document.createElement('option');
            option.value = key;
            option.textContent = label;
            userType.appendChild(option);
        });
    } catch (err) {
        console.error('فشل تحميل أنواع المستخدم:', err);
    }
}


if (form) {
    loadUserTypes();

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors();

        if (password.value !== confirm.value) {
            return showErr('كلمة السر وتأكيدها غير متطابقين', [password, confirm]);
        }

        try {
            const payload = {
                email: email.value.trim(),
                fname: fname.value.trim(),
                lname: lname.value.trim(),
                password: password.value,
                'confirm-password': confirm.value,
                type: type ? type.value : document.querySelector('input[name="userType"]:checked')?.value,
            };

            const res = await register(payload);
            if (res.success) {
                localStorage.setItem('pendingEmail', email.value.trim());
                window.location.href = '/verification-code';
            }

        } catch (err) {
            const msg = err?.response?.data?.message || 'فشل إنشاء الحساب';
            showErr(msg, [email, password]);
        }
    });
}
