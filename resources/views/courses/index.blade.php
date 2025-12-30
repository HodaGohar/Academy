@extends('layouts.main')

@section('title', 'Courses')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-4">Courses</h1>

    <!-- Server-side rendered datatable for SEO (hidden after Vue loads) -->
    <div id="server-datatable">
        <!-- <x-datatable
            :columns="['Title' => 'title', 'Description' => 'description', 'Price' => 'price']"
            :data="$courses"
            searchPlaceholder="Search courses..."
        /> -->
    </div>

    <!-- Vue datatable for dynamic updates (hidden initially) -->
    @php
        $datatableColumns = [
            ["label" => "Title", "field" => "title"],
            ["label" => "Description", "field" => "description"],
            ["label" => "Price", "field" => "price"],
        ];
    @endphp

    <div id="vue-datatable" class="mt-8" style="display: none;"
        data-initial='@json($courses)'
        data-columns='@json($datatableColumns)'>
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/pages/courses/index.js')
@endpush
