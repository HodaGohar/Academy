document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('curricula-table-body');

    if (!tableBody) return;

    const curricula = [
        {
            id: 1,
            name: 'المنهج المصري',
            description: 'منهج وزارة التربية والتعليم'
        },
        {
            id: 2,
            name: 'المنهج السعودي',
            description: 'منهج المملكة العربية السعودية'
        }
    ];

    let html = '';
    curricula.forEach(item => {
        html += `
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">
                <td class="px-6 py-4 font-medium">${item.name}</td>
                <td class="px-6 py-4">${item.description}</td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="/dashboard/curricula/${item.id}/edit" class="text-yellow-500" title="تعديل"><i data-feather="edit"></i></a>
                        <button class="text-red-500" title="حذف"><i data-feather="trash-2"></i></button>
                    </div>
                </td>
            </tr>
        `;
    });

    tableBody.innerHTML = html;
    feather.replace();
});
