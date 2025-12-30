@extends('layouts.main')

@section('title', 'لوحة التحكم - الكورسات')

@section('content')

    @include('includes.navbar-dark1')

    <!-- Start Hero -->
    <section class="relative py-5 bg-slate-50 dark:bg-slate-800 mt-[74px]">
        <div class="container">
            <h3 class="text-2xl font-semibold text-slate-900 dark:text-white">📚 لوحة التحكم - الكورسات</h3>
        </div>
    </section>
    <!-- End Hero -->

    <!-- Start Courses Table -->
    <section class="relative py-10">
        <div class="container">
            <div class="overflow-x-auto bg-white dark:bg-slate-900 rounded-xl shadow">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">
                    <thead class="bg-violet-600 text-white text-sm">
                        <tr>
                            <th class="px-6 py-3 text-left">الصورة</th>
                            <th class="px-6 py-3 text-left">العنوان</th>
                            <th class="px-6 py-3 text-left">الفيديو</th>
                            <th class="px-6 py-3 text-left">السعر</th>
                            <th class="px-6 py-3 text-left">التصنيف</th>
                            <th class="px-6 py-3 text-center">التحكم</th>
                        </tr>
                    </thead>
                    <tbody
                        class="bg-white dark:bg-slate-900 divide-y divide-gray-100 dark:divide-slate-800 text-sm text-slate-700 dark:text-slate-300"
                        id="courses-table">
                        <!-- بيانات الكورسات هتترندر ديناميكيًا -->
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script>
        const courses = [{
                id: 1,
                title: "Laravel Course",
                price: "199",
                category: "برمجة",
                thumbnail: "/assets/images/course/thumb-1.jpg",
                video: "https://www.youtube.com/embed/Z1RJmh_OqeA"
            },
            {
                id: 2,
                title: "UI/UX Design",
                price: "250",
                category: "تصميم",
                thumbnail: "/assets/images/course/thumb-2.jpg",
                video: "https://www.youtube.com/embed/tgbNymZ7vqY"
            },
            {
                id: 3,
                title: "Digital Marketing",
                price: "180",
                category: "تسويق",
                thumbnail: "/assets/images/course/thumb-3.jpg",
                video: "https://www.youtube.com/embed/ysz5S6PUM-U"
            },
        ];

        const courseTable = document.getElementById('courses-table');
        courseTable.innerHTML = courses.map(course => `
        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800 transition">
            <td class="px-6 py-4">
                <img src="${course.thumbnail}" alt="${course.title}" class="w-16 h-16 rounded-md object-cover shadow" />
            </td>
            <td class="px-6 py-4 font-medium">${course.title}</td>
            <td class="px-6 py-4">
                <div class="aspect-video w-32">
                    <iframe src="${course.video}" frameborder="0" allowfullscreen class="w-full h-full rounded-md shadow"></iframe>
                </div>
            </td>
            <td class="px-6 py-4">${course.price} جنيه</td>
            <td class="px-6 py-4">${course.category}</td>
            <td class="px-6 py-4 text-center">
                <div class="flex items-center justify-center gap-3">
                    <a href="#" class="text-blue-500 hover:text-blue-700" title="عرض"><i data-feather="eye" class="w-4 h-4"></i></a>
                    <a href="#" class="text-yellow-500 hover:text-yellow-600" title="تعديل"><i data-feather="edit" class="w-4 h-4"></i></a>
                    <button onclick="confirm('هل أنت متأكد من الحذف؟')" class="text-red-500 hover:text-red-600" title="حذف"><i data-feather="trash-2" class="w-4 h-4"></i></button>
                </div>
            </td>
        </tr>
    `).join('');

        feather.replace();
    </script>

@endsection
