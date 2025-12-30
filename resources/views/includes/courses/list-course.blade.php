@php
$courses = [
    [
        'id' => 1,
        'img' => 'assets/images/course/1.jpg', 
        'img1' => 'assets/images/team/2.jpg', 
        'name' => 'Calvin Carlo', 
        'price' => '$0', 
        'lessons' => '10 Lessons', 
        'students' => '49 Students', 
        'title' => 'The Ultimate Course Bundle', 
        'desc' => "The phrasal sequence of the is now so many campaign", 
    ],
    [
        'id' => 2,
        'img' => 'assets/images/course/2.jpg', 
        'img1' => 'assets/images/team/2.jpg', 
        'name' => 'Calvin Carlo', 
        'price' => '$19', 
        'lessons' => '10 Lessons', 
        'students' => '49 Students', 
        'title' => 'App Development Course', 
        'desc' => "The phrasal sequence of the is now so many campaign", 
    ],
    [
        'id' => 3,
        'img' => 'assets/images/course/3.jpg', 
        'img1' => 'assets/images/team/2.jpg', 
        'name' => 'Calvin Carlo', 
        'price' => '$29', 
        'lessons' => '10 Lessons', 
        'students' => '49 Students', 
        'title' => 'Spoken English Popular Course', 
        'desc' => "The phrasal sequence of the is now so many campaign", 
    ],
    [
        'id' => 4,
        'img' => 'assets/images/course/4.jpg', 
        'img1' => 'assets/images/team/2.jpg', 
        'name' => 'Calvin Carlo', 
        'price' => '$15', 
        'lessons' => '10 Lessons', 
        'students' => '49 Students', 
        'title' => 'Back-end Development Course', 
        'desc' => "The phrasal sequence of the is now so many campaign", 
    ],
    [
        'id' => 5,
        'img' => 'assets/images/course/5.jpg', 
        'img1' => 'assets/images/team/2.jpg', 
        'name' => 'Calvin Carlo', 
        'price' => '$24', 
        'lessons' => '10 Lessons', 
        'students' => '49 Students', 
        'title' => 'Front-end Development Course', 
        'desc' => "The phrasal sequence of the is now so many campaign", 
    ],
    [
        'id' => 6,
        'img' => 'assets/images/course/6.jpg', 
        'img1' => 'assets/images/team/2.jpg', 
        'name' => 'Calvin Carlo', 
        'price' => '$29', 
        'lessons' => '10 Lessons', 
        'students' => '49 Students', 
        'title' => 'Full stack Project in Nextjs Course', 
        'desc' => "The phrasal sequence of the is now so many campaign", 
    ],
    [
        'id' => 7,
        'img' => 'assets/images/course/7.jpg', 
        'img1' => 'assets/images/team/2.jpg', 
        'name' => 'Calvin Carlo', 
        'price' => '$15', 
        'lessons' => '10 Lessons', 
        'students' => '49 Students', 
        'title' => 'Why Is Education So Famous?', 
        'desc' => "The phrasal sequence of the is now so many campaign", 
    ],
    [
        'id' => 8,
        'img' => 'assets/images/course/8.jpg', 
        'img1' => 'assets/images/team/2.jpg', 
        'name' => 'Calvin Carlo', 
        'price' => '$24', 
        'lessons' => '10 Lessons', 
        'students' => '49 Students', 
        'title' => 'Difficult Things About Education.', 
        'desc' => "The phrasal sequence of the is now so many campaign", 
    ],
    [
        'id' => 9,
        'img' => 'assets/images/course/9.jpg', 
        'img1' => 'assets/images/team/2.jpg', 
        'name' => 'Calvin Carlo', 
        'price' => '$29', 
        'lessons' => '10 Lessons', 
        'students' => '49 Students', 
        'title' => 'Online Courses from Edupath', 
        'desc' => "The phrasal sequence of the is now so many campaign", 
    ],
    [
        'id' => 10,
        'img' => 'assets/images/course/10.jpg', 
        'img1' => 'assets/images/team/2.jpg', 
        'name' => 'Calvin Carlo', 
        'price' => '$15', 
        'lessons' => '10 Lessons', 
        'students' => '49 Students', 
        'title' => 'Financial Investing Course', 
        'desc' => "The phrasal sequence of the is now so many campaign", 
    ],
    [
        'id' => 11,
        'img' => 'assets/images/course/11.jpg', 
        'img1' => 'assets/images/team/2.jpg', 
        'name' => 'Calvin Carlo', 
        'price' => '$24', 
        'lessons' => '10 Lessons', 
        'students' => '49 Students', 
        'title' => 'Learning Digital Marketing', 
        'desc' => "The phrasal sequence of the is now so many campaign", 
    ],
    [
        'id' => 12,
        'img' => 'assets/images/course/12.jpg', 
        'img1' => 'assets/images/team/2.jpg', 
        'name' => 'Calvin Carlo', 
        'price' => '$29', 
        'lessons' => '10 Lessons', 
        'students' => '49 Students', 
        'title' => 'Master the Fundamentals of Math', 
        'desc' => "The phrasal sequence of the is now so many campaign", 
    ]
];
@endphp

@foreach ($courses as $item)
<div
    class="group bg-white dark:bg-slate-900 rounded-md shadow-md hover:shadow-lg shadow-slate-100 dark:shadow-slate-800 transition duration-500 w-full mx-auto">
    <div class="md:flex">
        <div class="p-3 md:pe-0 md:pb-3 pb-0 relative md:shrink-0">
            <img src="{{ asset($item['img']) }}" class="rounded-md size-full object-cover md:w-48" alt="">
            <div class="absolute start-6 top-6">
                <span class="bg-violet-600 text-white text-[12px] px-2.5 py-1 rounded-md h-4">Free</span>
                <span class="bg-violet-600 text-white text-[12px] px-2.5 py-1 rounded-md h-4">Event</span>
            </div>

            <div class="absolute md:bottom-5 -bottom-5 md:-end-5 end-6">
                <span
                    class="bg-violet-600 text-white size-10 flex items-center justify-center rounded-full shadow-md shadow-slate-100 dark:shadow-slate-800 font-semibold">{{ $item['price'] }}</span>
            </div>
        </div>

        <div class="p-6 w-full">
            <div class="flex mb-3">
                <span class="text-slate-400 text-sm flex items-center"><i data-feather="book"
                        class="text-slate-900 dark:text-white size-[14px] me-1"></i>{{ $item['lessons'] }}</span>
                <span class="text-slate-400 text-sm flex items-center ms-3"><i data-feather="users"
                        class="text-slate-900 dark:text-white size-[14px] me-1"></i>{{ $item['students'] }}</span>
            </div>

            <a href="{{ route('course-detail-two', ['id' => $item['id']]) }}"
                class="text-lg hover:text-violet-600 font-medium">{{ $item['title'] }}</a>

            <p class="text-slate-400 mt-2">{{ $item['desc'] }}</p>

            <div class="flex justify-between md:mt-12 mt-3">
                <span class="flex items-center"><img src="{{ asset($item['img1']) }}"
                        class="size-8 rounded-full shadow shadow-slate-100 dark:shadow-slate-800 me-2" alt=""> <a
                        href="" class="hover:text-violet-600 font-medium"> {{ $item['name'] }}</a></span>
                <a href=""
                    class="h-8 px-3 tracking-wide inline-flex items-center justify-center font-medium rounded-md bg-violet-600/10 hover:bg-violet-600 text-violet-600 hover:text-white text-sm">Explore
                    <i class="mdi mdi-arrow-right align-middle ms-1"></i></a>
            </div>
        </div>
    </div>
</div>
<!--end content-->
@endforeach