@extends('layouts.main')
@section('title', 'تعديل المرحلة')
@section('content')
    @include('includes.navbar-dark1')
    <section class="py-10 bg-slate-50 dark:bg-slate-800 mt-[74px]">
        <div class="container max-w-3xl mx-auto">
            <h1 class="text-2xl font-semibold mb-6 text-slate-900 dark:text-white">✏️ تعديل المرحلة</h1>
            <form>
                <div class="grid gap-6">
                    <div>
                        <label class="block mb-1 font-medium">اسم المرحلة</label>
                        <input type="text" value="الاعدادية"
                            class="w-full h-10 px-3 rounded-md border focus:outline-none focus:ring focus:ring-violet-300">
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">الوصف</label>
                        <textarea class="w-full h-24 px-3 py-2 rounded-md border focus:outline-none focus:ring focus:ring-violet-300">ddddddddd</textarea>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">المقرر الدراسي</label>
                        <select
                            class="w-full h-10 px-3 rounded-md border focus:outline-none focus:ring focus:ring-violet-300">
                            <option>المقرر 1</option>
                            <option selected>المقرر 2</option>
                        </select>
                    </div>
                    <div class="text-end">
                        <button type="submit"
                            class="bg-violet-600 hover:bg-violet-700 text-white text-sm px-6 py-2 rounded-md shadow">حفظ
                            التعديلات</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
