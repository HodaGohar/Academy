@extends('layouts.main')

@section('title', 'إدارة المراحل')

@section('content')
    @include('includes.navbar-dark1')

    <section class="py-10 bg-slate-50 dark:bg-slate-800 mt-[74px]">
        <div class="container">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">🏫 إدارة المراحل</h1>
                <a href="{{ url('/dashboard/stages/create') }}"
                    class="bg-violet-600 hover:bg-violet-700 text-white text-sm px-4 py-2 rounded-md shadow">
                    + إضافة مرحلة جديدة
                </a>
            </div>

            <div class="overflow-x-auto bg-white dark:bg-slate-900 rounded-xl shadow">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">
                    <thead class="bg-violet-600 text-white text-sm">
                        <tr>
                            <th class="px-6 py-3 text-left">الاسم</th>
                            <th class="px-6 py-3 text-left">الوصف</th>
                            <th class="px-6 py-3 text-left">المنهج</th>
                            <th class="px-6 py-3 text-center">التحكم</th>
                        </tr>
                    </thead>
                    <tbody id="stages-table-body"
                        class="text-sm text-slate-700 dark:text-slate-300 divide-y divide-gray-100 dark:divide-slate-800">
                        <!-- AJAX content -->
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @vite('resources/js/pages/stages/index.js')
@endpush
