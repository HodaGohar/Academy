@extends('layouts.main')

@section('title', 'إضافة صف دراسي')

@section('content')
    @include('includes.navbar-dark1')
    <section class="py-10 bg-slate-50 dark:bg-slate-800 mt-[74px]">
        <div class="container max-w-2xl mx-auto">
            <h1 class="text-2xl font-semibold mb-6 text-slate-900 dark:text-white">➕ إضافة صف دراسي جديد</h1>
            <form>
                <div class="grid gap-6">
                    <div>
                        <label class="block mb-1 font-medium">اسم الصف</label>
                        <input type="text" class="w-full h-10 px-3 rounded-md border">
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">الوصف</label>
                        <textarea class="w-full px-3 py-2 rounded-md border"></textarea>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">المرحلة</label>
                        <select class="w-full h-10 px-3 rounded-md border">
                            <option>اختر المرحلة</option>
                        </select>
                    </div>
                    <div class="text-end">
                        <button
                            class="bg-violet-600 hover:bg-violet-700 text-white text-sm px-6 py-2 rounded-md shadow">حفظ</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
