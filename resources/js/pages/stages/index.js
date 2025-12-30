document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('stages-table-body');
    if (!tableBody) return;

    const stages = [
        { id: 1, name: 'الإعدادية', description: 'مرحلة ما قبل الثانوية', curriculum: 'المقرر 1' },
        { id: 2, name: 'الثانوية', description: 'المرحلة النهائية', curriculum: 'المقرر 2' }
    ];

    let html = '';
    stages.forEach(stage => {
        html += `
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">
                <td class="px-6 py-4 font-medium">${stage.name}</td>
                <td class="px-6 py-4">${stage.description}</td>
                <td class="px-6 py-4">${stage.curriculum}</td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="/dashboard/stages/${stage.id}" class="text-blue-500" title="عرض"><i data-feather="eye"></i></a>
                        <a href="/dashboard/stages/${stage.id}/edit" class="text-yellow-500" title="تعديل"><i data-feather="edit"></i></a>
                        <button class="text-red-500" title="حذف"><i data-feather="trash-2"></i></button>
                    </div>
                </td>
            </tr>
        `;
    });

    tableBody.innerHTML = html;
    feather.replace();
});
