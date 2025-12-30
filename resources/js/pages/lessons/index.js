document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('lessons-table-body');

    if (!tableBody) return;

    axios.get('/api/lessons/index')
        .then(response => {
            const lessons = response.data.data || [];

            let html = '';
            lessons.forEach(lesson => {
                html += `
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">
                        <td class="px-6 py-4">
                            <img src="${lesson.cover_image}" alt="${lesson.title}" class="w-16 h-16 object-cover rounded-md">
                        </td>
                        <td class="px-6 py-4 font-medium">${lesson.title}</td>
                        <td class="px-6 py-4">${lesson.course?.title ?? '—'}</td>
                        <td class="px-6 py-4">
                            ${lesson.youtubes?.map(video => `
                                <div class="mb-2">
                                    <span class="block text-sm font-semibold">${video.name}</span>
                                    <a href="${video.youtube_link}" target="_blank" class="text-blue-600 underline text-sm">مشاهدة</a>
                                </div>
                            `).join('') || '—'}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="/dashboard/lessons/${lesson.id}" class="text-blue-500" title="عرض"><i data-feather="eye"></i></a>
                                <a href="/dashboard/lessons/${lesson.id}/edit" class="text-yellow-500" title="تعديل"><i data-feather="edit"></i></a>
                                <button class="text-red-500 btn-delete" data-id="${lesson.id}" title="حذف"><i data-feather="trash-2"></i></button>
                            </div>
                        </td>
                    </tr>
                `;
            });

            tableBody.innerHTML = html;
            feather.replace();
        })
        .catch(error => {
            console.error('حدث خطأ أثناء جلب الدروس:', error);
        });

    document.addEventListener('click', function (e) {
        if (e.target.closest('.btn-delete')) {
            const id = e.target.closest('.btn-delete').dataset.id;

            if (confirm('هل أنت متأكد أنك تريد حذف هذا الدرس؟')) {
                axios.delete(`/api/lessons/${id}`)
                    .then(() => {
                        e.target.closest('tr').remove();
                    })
                    .catch(err => {
                        alert('حدث خطأ أثناء الحذف');
                        console.error(err);
                    });
            }
        }
    });
});
