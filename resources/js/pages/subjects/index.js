document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('subjects-table-body');
    if (!tableBody) return;

    const subjects = [
        { id: 1, name: 'كيمياء', description: 'شرح الكيمياء للثانوية العامة' },
        { id: 2, name: 'فيزياء', description: 'مادة الفيزياء للثانوي' },
    ];

    let html = '';
    subjects.forEach(subject => {
        html += `
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">
                <td class="px-6 py-4 font-medium">${subject.name}</td>
                <td class="px-6 py-4">${subject.description}</td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="/dashboard/subjects/${subject.id}/edit" class="text-yellow-500" title="تعديل">
                            <i data-feather="edit"></i>
                        </a>
                        <button class="text-red-500" title="حذف">
                            <i data-feather="trash-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });

    tableBody.innerHTML = html;
    feather.replace();
});
