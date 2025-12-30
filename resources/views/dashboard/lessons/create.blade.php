@extends('layouts.main')

@section('title', 'إضافة درس')

@section('content')
    @include('includes.navbar-dark1')

    <section class="py-10 bg-slate-50 dark:bg-slate-800 mt-[74px]">
        <div class="container max-w-5xl mx-auto">
            <h1 class="text-3xl font-bold mb-6 text-slate-900 dark:text-white flex items-center gap-2">
                <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                إضافة درس جديد
            </h1>

            <div id="alert-box" class="hidden mb-4 p-4 rounded-lg text-white text-sm"></div>

            <form id="lesson-form" enctype="multipart/form-data"
                class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1">عنوان الدرس</label>
                        <input type="text" name="title" required
                            class="w-full h-11 px-4 rounded-md border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1">الدورة
                            المرتبطة</label>
                        <select name="course_id"
                            class="w-full h-11 px-4 rounded-md border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-violet-500">
                            <option value="1">الكيمياء - الصف الثالث الثانوي</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1">وصف الدرس</label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-2 rounded-md border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-violet-500"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1">تحميل صورة
                            الغلاف</label>
                        <input type="file" name="cover_image" id="cover_image_input"
                            class="block w-full text-sm text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-800 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100">
                    </div>

                    <div>
                        <img id="cover_preview"
                            class="hidden w-full h-40 object-cover rounded-md border border-slate-200 dark:border-slate-600" />
                    </div>
                </div>

                <div id="videos-wrapper" class="mt-8">
                    <label class="block mb-2 text-base font-semibold text-gray-800 dark:text-white">الفيديوهات</label>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="video-input border p-4 rounded-md bg-slate-100 dark:bg-slate-700 relative">
                            <input type="hidden" name="content[0][type]" value="youtube" class="video-type">

                            <div class="mb-2">
                                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">نوع
                                    الفيديو</label>
                                <select name="content[0][source]"
                                    class="video-source w-full h-10 px-2 rounded-md border dark:bg-slate-600 dark:text-white">
                                    <option value="youtube">يوتيوب</option>
                                    <option value="media">من الميديا</option>
                                </select>
                            </div>

                            <div class="mb-2">
                                <input type="text" name="content[0][name]" placeholder="اسم الفيديو"
                                    class="w-full h-10 px-3 rounded-md border dark:bg-slate-600 dark:text-white" />
                            </div>

                            <div class="mb-2 youtube-input">
                                <input type="url" name="content[0][youtube_link]" placeholder="رابط اليوتيوب"
                                    class="w-full h-10 px-3 rounded-md border dark:bg-slate-600 dark:text-white" />
                            </div>

                            <div class="mb-2 media-input hidden">
                                <input type="file" name="content[0][media_file]"
                                    class="w-full h-10 px-3 rounded-md border bg-white dark:bg-slate-600 text-sm dark:text-white"
                                    accept="video/*">
                            </div>

                            <button type="button"
                                class="remove-video absolute top-2 left-2 text-red-500 hover:text-red-700 text-sm">✖</button>
                        </div>
                    </div>

                    <button type="button" id="add-video" class="mt-4 text-sm text-violet-600 hover:underline">
                        + إضافة فيديو آخر
                    </button>
                </div>


                <div class="text-end">
                    <button type="submit"
                        class="inline-flex items-center justify-center bg-violet-600 hover:bg-violet-700 text-white font-semibold text-sm px-6 py-3 rounded-lg shadow-md transition duration-200">
                        حفظ الدرس
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    @vite('resources/js/pages/lessons/create.js')
@endpush
