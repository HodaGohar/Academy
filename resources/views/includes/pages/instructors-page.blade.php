@php
$pages = [
    [
        'img' => 'assets/images/team/1.jpg', 
        'name' => 'Megan Cade', 
        'title' => "UI/UX Expert", 
    ],
    [
        'img' => 'assets/images/team/2.jpg', 
        'name' => 'Ramon Gibson', 
        'title' => "Science Teacher", 
    ],
    [
        'img' => 'assets/images/team/3.jpg', 
        'name' => 'Stella Robinson', 
        'title' => "Math Specialist", 
    ],
    [
        'img' => 'assets/images/team/4.jpg', 
        'name' => 'Paul Phelan', 
        'title' => "Assistant Teacher", 
    ],
    [
        'img' => 'assets/images/team/5.jpg', 
        'name' => 'Nancy Hall', 
        'title' => "UI/UX Expert", 
    ],
    [
        'img' => 'assets/images/team/6.jpg', 
        'name' => 'Wendy Buckley', 
        'title' => "Science Teacher", 
    ],
    [
        'img' => 'assets/images/team/7.jpg', 
        'name' => 'Sammy Adkins', 
        'title' => "Math Specialist", 
    ],
    [
        'img' => 'assets/images/team/8.jpg', 
        'name' => 'Cornelia Jefferson', 
        'title' => "Assistant Teacher", 
    ]
];
@endphp

@foreach ($pages as $item)
<div class="group text-center">
    <div class="relative inline-block mx-auto rounded-full overflow-hidden">
        <img src="{{ asset($item['img']) }}" class="" alt="">
        <div
            class="absolute inset-0 bg-gradient-to-b from-transparent to-black rounded-full opacity-0 group-hover:opacity-100 duration-500">
        </div>

        <ul class="list-none absolute start-0 end-0 -bottom-20 group-hover:bottom-5 duration-500">
            <li class="inline"><a href=""
                    class="size-8 inline-flex items-center justify-center tracking-wide align-middle duration-500 text-base text-center bg-violet-600 text-white rounded-full"><i
                        data-feather="facebook" class="size-4"></i></a></li>
            <li class="inline"><a href=""
                    class="size-8 inline-flex items-center justify-center tracking-wide align-middle duration-500 text-base text-center bg-violet-600 text-white rounded-full"><i
                        data-feather="instagram" class="size-4"></i></a></li>
            <li class="inline"><a href=""
                    class="size-8 inline-flex items-center justify-center tracking-wide align-middle duration-500 text-base text-center bg-violet-600 text-white rounded-full"><i
                        data-feather="linkedin" class="size-4"></i></a></li>
        </ul>
        <!--end icon-->
    </div>

    <div class="content mt-3">
        <a href="" class="text-lg font-medium hover:text-violet-600 duration-500">{{ $item['name'] }}</a>
        <p class="text-slate-400">{{ $item['title'] }}</p>
    </div>
</div>
<!--end content-->
@endforeach