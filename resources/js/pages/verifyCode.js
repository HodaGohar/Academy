import api from '../axios.js';

const form      = document.getElementById('codeForm');
const inputs    = document.querySelectorAll('#codeInputs input');
const errorBox  = document.getElementById('codeError');
const resendBtn = document.getElementById('resendBtn');
const email     = localStorage.getItem('pendingEmail');

if (!email) {
  window.location.href = '/signup';
}

function clearError() {
  errorBox.classList.add('hidden', 'opacity-0');
}

function showError(msg) {
  errorBox.textContent = msg;
  errorBox.classList.remove('hidden', 'opacity-0');
  errorBox.classList.add('opacity-100');
  setTimeout(() => {
    errorBox.classList.replace('opacity-100', 'opacity-0');
    setTimeout(() => errorBox.classList.add('hidden'), 300);
  }, 4000);
}

inputs.forEach((input, idx) => {
  input.addEventListener('input', () => {
    if (input.value.length === 1) {
      if (idx < inputs.length - 1) inputs[idx + 1].focus();
      else input.blur();
    }
  });

  input.addEventListener('keydown', (e) => {
    if (e.key === 'Backspace' && input.value === '' && idx > 0) {
      inputs[idx - 1].focus();
    }
  });
});

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  clearError();

  const code = Array.from(inputs).map(el => el.value.trim()).join('');

  if (code.length !== 6) {
    return showError('أدخل الكود المكوَّن من 6 أرقام');
  }

  try {
    const { data } = await api.post('/verifyCode', {
      email,
      verification_code: code
    });

    if (data.success) {
      localStorage.removeItem('pendingEmail');
      window.location.href = '/';
    } else {
      showError(data.message || 'كود غير صحيح');
    }
  } catch (err) {
    const msg = err?.response?.data?.message || 'حدث خطأ فى التحقق';
    showError(msg);
  }
});

resendBtn.addEventListener('click', async () => {
  clearError();
  try {
    await api.post('/resendCode', { email });
    showError('تم إرسال كود جديد إلى بريدك الإلكترونى');
  } catch (err) {
    showError('تعذر إرسال الكود، حاول لاحقًا');
  }
});
