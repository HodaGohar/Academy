@php
$blogs = [
    [
        'id' => 2,
        'img' => 'assets/images/course/2.jpg', 
        'name' => 'University', 
        'title' => "The Psychology of Learning: How Cognitive", 
    ],
    [
        'id' => 3,
        'img' => 'assets/images/course/3.jpg', 
        'name' => 'Developer', 
        'title' => "Crafting Compelling Presentations: Design", 
    ],
    [
        'id' => 4,
        'img' => 'assets/images/course/4.jpg', 
        'name' => 'HTML5', 
        'title' => "Demystifying Data Science: A Beginner’s", 
    ]
];
@endphp

@foreach ($blogs as $item)
<div class="group relative h-fit overflow-hidden bg-white dark:bg-slate-900 rounded-md shadow dark:shadow-gray-700 transition-all duration-500">
    <div class="relative overflow-hidden">
        <img src="{{ asset($item['img']) }}" class="" alt="">
        <div class="absolute start-6 bottom-6">
            <span class="bg-violet-600 text-white text-[12px] px-2.5 py-1 rounded-md h-4">{{ $item['name'] }}</span>
        </div>
    </div>

    <div class="relative p-6">
        <div class="">
            <div class="flex justify-between mb-4">
                <span class="text-slate-400 text-sm flex items-center"><i data-feather="calendar"
                        class="size-4 me-1"></i> 3rd Oct 24</span>
                <span class="text-slate-400 text-sm flex items-center"><i data-feather="clock" class="size-4 me-1"></i>
                    5 Min</span>
            </div>

            <a href="{{ route('blog-detail', ['id' => $item['id']]) }}" class="text-lg hover:text-violet-600 font-medium">{{ $item['title'] }}</a>

            <div class="mt-3">
                <a href="{{ route('blog-detail', ['id' => $item['id']]) }}"
                    class="btn btn-link hover:text-violet-600 after:bg-violet-600 duration-500 ease-in-out">Read More <i
                        class="mdi mdi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>
<!--end content-->
@endforeach