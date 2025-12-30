import api from '../axios.js';

export async function listCourses(page = 1) {
    const { data } = await api.get(`/courses/index?page=${page}`);
    return data;
}
