<!-- resources/views/dashboard/courses/index.blade.php -->
@extends('layouts.main')

@section('title', 'إدارة الكورسات')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-4">Courses</h1>
    @php
        $datatableColumns = [
            ["label" => "العنوان", "field" => "title"],
            ["label" => "الوصف", "field" => "description"],
            ["label" => "السعر", "field" => "price"],
        ];
    @endphp

    <div id="vue-datatable" class="mt-8" style="display: none;"
        API="/api/courses/index"
        data-initial='@json($courses)'
        data-columns='@json($datatableColumns)'>
    </div>
</div>

@endsection

@push('scripts')
    @vite('resources/js/pages/courses/index.js')
@endpush
