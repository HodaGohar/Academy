document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('grades-table-body');

    if (!tableBody) return;

    const grades = [
        {
            id: 1,
            name: 'الصف الأول الثانوي',
            description: 'الصف الأول ضمن المرحلة الثانوية',
            stage: 'المرحلة الثانوية',
        },
        {
            id: 2,
            name: 'الصف الثاني الثانوي',
            description: 'الصف الثاني ضمن المرحلة الثانوية',
            stage: 'المرحلة الثانوية',
        },
        {
            id: 3,
            name: 'الصف الثالث الإعدادي',
            description: 'الصف الأخير ضمن المرحلة الإعدادية',
            stage: 'المرحلة الإعدادية',
        },
    ];

    let html = '';
    grades.forEach(grade => {
        html += `
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">
                <td class="px-6 py-4 font-medium">${grade.name}</td>
                <td class="px-6 py-4">${grade.description}</td>
                <td class="px-6 py-4">${grade.stage}</td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="/dashboard/grades/${grade.id}" class="text-blue-500" title="عرض"><i data-feather="eye"></i></a>
                        <a href="/dashboard/grades/${grade.id}/edit" class="text-yellow-500" title="تعديل"><i data-feather="edit"></i></a>
                        <button class="text-red-500" title="حذف"><i data-feather="trash-2"></i></button>
                    </div>
                </td>
            </tr>
        `;
    });

    tableBody.innerHTML = html;
    feather.replace(); 
});
