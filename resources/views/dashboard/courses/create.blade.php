@extends('layouts.main')

@section('title', 'إضافة كورس')

@section('content')
    @include('includes.navbar-dark1')

    <section class="py-10 bg-slate-50 dark:bg-slate-800 mt-[74px]">
        <div class="container max-w-3xl mx-auto">
            <h1 class="text-2xl font-semibold mb-6 text-slate-900 dark:text-white">➕ إضافة كورس جديد</h1>

            <form id="create-course-form" enctype="multipart/form-data">
                <div class="grid gap-6">

                    <div>
                        <label class="block mb-1 font-medium text-slate-700 dark:text-white">عنوان الكورس</label>
                        <input type="text" name="title"
                            class="w-full h-10 px-3 rounded-md border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-900 focus:outline-none focus:ring focus:ring-violet-300 dark:text-white">
                    </div>

                    <div>
                        <label class="block mb-1 font-medium text-slate-700 dark:text-white">تحميل صورة للكورس</label>
                        <input type="file" name="image"
                            class="block w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100">
                    </div>

                    <div>
                        <label class="block mb-1 font-medium text-slate-700 dark:text-white">نوع الفيديو التعريفي</label>
                        <select name="video_type" id="video-type"
                            class="w-full h-10 px-3 rounded-md border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-900 dark:text-white">
                            <option value="link">رابط يوتيوب / Vimeo</option>
                            <option value="upload">رفع فيديو من الجهاز</option>
                        </select>
                    </div>

                    <div id="video-link-group">
                        <label class="block mb-1 font-medium text-slate-700 dark:text-white">رابط الفيديو</label>
                        <input type="url" name="video_link"
                            class="w-full h-10 px-3 rounded-md border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-900 focus:outline-none focus:ring focus:ring-violet-300 dark:text-white">
                    </div>

                    <div id="video-upload-group" class="hidden">
                        <label class="block mb-1 font-medium text-slate-700 dark:text-white">رفع فيديو من الجهاز</label>
                        <input type="file" name="video_file"
                            class="block w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100">
                    </div>

                    <div class="text-end">
                        <button type="submit"
                            class="bg-violet-600 hover:bg-violet-700 text-white text-sm px-6 py-2 rounded-md shadow">
                            حفظ
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')

@endpush
