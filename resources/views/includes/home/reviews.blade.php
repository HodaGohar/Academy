@php
$reviews = [
    [
        'img' => 'assets/images/team/1.jpg', 
        'name' => 'Megan Cade', 
        'title' => "Student", 
        'desc' => "Online education has allowed me to balance work and study easily. The flexibility of choosing when to study has made it a perfect fit for my busy schedule!", 
    ],
    [
        'img' => 'assets/images/team/2.jpg', 
        'name' => 'Ramon Gibson', 
        'title' => "Student", 
        'desc' => "I was surprised by how interactive online courses can be. The live discussions and group projects kept me engaged, and I felt connected to my classmates.", 
    ],
    [
        'img' => 'assets/images/team/3.jpg', 
        'name' => 'Stella Robinson', 
        'title' => "Student", 
        'desc' => "Studying online saved me a lot of money, and I didn't have to commute. The quality of the courses was fantastic, and I could learn at my own pace.", 
    ],
    [
        'img' => 'assets/images/team/4.jpg', 
        'name' => 'Paul Phelan', 
        'title' => "Student", 
        'desc' => "Online learning requires discipline, but it’s worth it. I had to work on time management, but the flexibility and quality of the content made it rewarding.", 
    ],
    [
        'img' => 'assets/images/team/5.jpg', 
        'name' => 'Christa Smith', 
        'title' => "Student", 
        'desc' => "Taking online courses has helped me grow professionally. I could apply what I learned immediately at work, and the knowledge I gained was practical and up-to-date.", 
    ],
    [
        'img' => 'assets/images/team/6.jpg', 
        'name' => 'Calvin Carlo', 
        'title' => "Student", 
        'desc' => "The biggest advantage of online education is convenience, but it requires self-motivation. If you're committed, it’s a great way to advance your skills.", 
    ]
];
@endphp

@foreach ($reviews as $item)
<div class="tiny-slide">
    <div class="mx-3">
        <ul class="text-md font-medium text-amber-500 list-none mb-2">
            <li class="inline"><i class="mdi mdi-star"></i></li>
            <li class="inline"><i class="mdi mdi-star"></i></li>
            <li class="inline"><i class="mdi mdi-star"></i></li>
            <li class="inline"><i class="mdi mdi-star"></i></li>
            <li class="inline"><i class="mdi mdi-star"></i></li>
        </ul>

        <p class="text-lg text-slate-400"> " {{ $item['desc'] }} " </p>

        <div class="flex items-center mt-3">
            <img src="{{ asset($item['img']) }}"
                class="size-12 rounded-full shadow-md shadow-slate-100 dark:shadow-slate-800" alt="">
            <div class="ms-2">
                <h6 class="font-semibold">{{ $item['name'] }}</h6>
                <span class="text-slate-400 text-sm">{{ $item['title'] }}</span>
            </div>
        </div>
    </div>
</div>
@endforeach