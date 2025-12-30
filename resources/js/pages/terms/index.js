document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('terms-table-body');
    if (!tableBody) return;

    const terms = [
        { id: 1, name: 'الترم الأول', description: 'يبدأ في سبتمبر' },
        { id: 2, name: 'الترم الثاني', description: 'يبدأ في فبراير' },
    ];

    let html = '';
    terms.forEach(term => {
        html += `
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">
                <td class="px-6 py-4 font-medium">${term.name}</td>
                <td class="px-6 py-4">${term.description}</td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="/dashboard/terms/${term.id}/edit" class="text-yellow-500" title="تعديل">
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
