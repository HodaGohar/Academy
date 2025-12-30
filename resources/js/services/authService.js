import api from '../axios.js';
import { setToken } from '../utils/storage.js';

export async function login(email, password) {
    const { data } = await api.post('/login', { email, password });
    if (data.success) setToken(data.access_token);
    return data;
}

export async function register(payload) {
    const { data } = await api.post('/register', payload);
    if (data.success) setToken(data.access_token);
    return data;
}

export async function resetPassword(payload) {
    const { data } = await api.post('/reset_password', payload);
    if (data.success) setToken(data.access_token);
    return data;
}

export async function getUserTypes() {
    const { data } = await api.get('/lookups/users');
    return data;
}

export async function logout() {
    await api.post('/logout');
    localStorage.clear();
}
