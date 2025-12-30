import { listCourses } from '../services/courseService.js';

async function fetchCourses(page = 1) {
    try {
        const data = await listCourses(page); // data = { data: [...], current_page, last_page }
        renderCourses(data.data);
        renderPagination(data.meta.current_page, data.meta.last_page);
    } catch (err) {
        console.error('Failed to fetch courses:', err);
    }
}

function renderCourses(courses) {
    const container = document.getElementById('courses-list');
    container.innerHTML = '';
    courses.forEach(item => {
        container.innerHTML += `
            <div class="group bg-white dark:bg-slate-900 rounded-md shadow-md hover:shadow-lg shadow-slate-100 dark:shadow-slate-800 transition duration-500 w-full mx-auto mb-5">
                <div class="md:flex">
                    <div class="p-3 md:pe-0 md:pb-3 pb-0 relative md:shrink-0">
                        <img src="${item.img}" class="rounded-md size-full object-cover md:w-48" alt="">
                        <div class="absolute start-6 top-6">
                            <span class="bg-violet-600 text-white text-[12px] px-2.5 py-1 rounded-md h-4">مجانا</span>
                        </div>
                        <div class="absolute md:bottom-5 -bottom-5 md:-end-5 end-6">
                            <span class="bg-violet-600 text-white size-10 flex items-center justify-center rounded-full shadow-md shadow-slate-100 dark:shadow-slate-800 font-semibold">${item.price}</span>
                        </div>
                    </div>
                    <div class="p-6 w-full">
                        <div class="flex mb-3">
                            <span class="text-slate-400 text-sm flex items-center"><i data-feather="book" class="text-slate-900 dark:text-white size-[14px] me-1"></i>${item.lessons_count} درس</span>
                            <span class="text-slate-400 text-sm flex items-center ms-3"><i data-feather="users" class="text-slate-900 dark:text-white size-[14px] me-1"></i>${item.students_count} طالب</span>
                        </div>
                        <a href="/course-detail-two/${item.id}" class="text-lg hover:text-violet-600 font-medium">${item.title}</a>
                        <p class="text-slate-400 mt-2">${item.description}</p>
                        <div class="flex justify-between md:mt-12 mt-3">
                            <span class="flex items-center"><img src="${item.img1}" class="size-8 rounded-full shadow shadow-slate-100 dark:shadow-slate-800 me-2" alt=""> <a href="" class="hover:text-violet-600 font-medium"> ${item.name}</a></span>
                            <a href="" class="h-8 px-3 tracking-wide inline-flex items-center justify-center font-medium rounded-md bg-violet-600/10 hover:bg-violet-600 text-violet-600 hover:text-white text-sm">ابدأ <i class="mdi mdi-arrow-left align-middle ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    if (window.feather) window.feather.replace();
}

function renderPagination(current, last) {
    let container = document.getElementById('pagination');
    if (!container) {
        container = document.createElement('div');
        container.id = 'pagination';
        document.getElementById('courses-list').after(container);
    }

    let html = `
    ${last}
    <div class="grid md:grid-cols-12 grid-cols-1 mt-6">
        <div class="md:col-span-12 text-center">
            <nav>
                <ul class="inline-flex items-center -space-x-px">
                    <li>
                        <a href="#" class="size-8 inline-flex justify-center items-center mx-1 rounded-full text-slate-400 bg-white dark:bg-slate-900 hover:text-white shadow-sm shadow-slate-100 dark:shadow-slate-800 hover:border-violet-600 dark:hover:border-violet-600 hover:bg-violet-600 dark:hover:bg-violet-600"
                            data-page="${current > 1 ? current - 1 : 1}">
                            <i class="mdi mdi-chevron-left text-[20px]"></i>
                        </a>
                    </li>
    `;

    // Only one <li> in the loop for each page
    for (let i = 1; i <= last; i++) {
        html += `
            <li>
                <a href="#" 
                   class="size-8 inline-flex justify-center items-center mx-1 rounded-full 
                   ${i === current ? 'text-white bg-violet-600 z-10' : 'text-slate-400 hover:text-white bg-white dark:bg-slate-900 shadow-sm shadow-slate-100 dark:shadow-slate-800 hover:border-violet-600 dark:hover:border-violet-600 hover:bg-violet-600 dark:hover:bg-violet-600'}"
                   data-page="${i}"
                   ${i === current ? 'aria-current="page"' : ''}>
                   ${i}
                </a>
            </li>
        `;
    }

    html += `
                    <li>
                        <a href="#" class="size-8 inline-flex justify-center items-center mx-1 rounded-full text-slate-400 bg-white dark:bg-slate-900 hover:text-white shadow-sm shadow-slate-100 dark:shadow-slate-800 hover:border-violet-600 dark:hover:border-violet-600 hover:bg-violet-600 dark:hover:bg-violet-600"
                            data-page="${current < last ? current + 1 : last}">
                            <i class="mdi mdi-chevron-right text-[20px]"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    `;

    container.innerHTML = html;

    // Add event listeners for pagination
    container.querySelectorAll('a[data-page]').forEach(btn => {
        btn.onclick = (e) => {
            e.preventDefault();
            const page = Number(btn.getAttribute('data-page'));
            if (page !== current) fetchCourses(page);
        };
    });
}

fetchCourses();