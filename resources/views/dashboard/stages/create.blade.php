@extends('layouts.main')
@section('title', 'إضافة مرحلة')
@section('content')
    @include('includes.navbar-dark1')
    <section class="py-10 bg-slate-50 dark:bg-slate-800 mt-[74px]">
        <div class="container max-w-3xl mx-auto">
            <h1 class="text-2xl font-semibold mb-6 text-slate-900 dark:text-white">➕ إضافة مرحلة جديدة</h1>
            <form>
                <div class="grid gap-6">
                    <div>
                        <label class="block mb-1 font-medium">اسم المرحلة</label>
                        <input type="text"
                            class="w-full h-10 px-3 rounded-md border focus:outline-none focus:ring focus:ring-violet-300">
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">الوصف</label>
                        <textarea class="w-full h-24 px-3 py-2 rounded-md border focus:outline-none focus:ring focus:ring-violet-300"></textarea>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">المقرر الدراسي</label>
                        <select
                            class="w-full h-10 px-3 rounded-md border focus:outline-none focus:ring focus:ring-violet-300">
                            <option selected disabled>اختر المقرر</option>
                        </select>
                    </div>
                    <div class="text-end">
                        <button type="submit"
                            class="bg-violet-600 hover:bg-violet-700 text-white text-sm px-6 py-2 rounded-md shadow">حفظ</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
