@php
$ctas = [
    [
        'number' => '1010', 
        'target' => '1548', 
        'symbol' => '+', 
        'title' => 'Courses', 
    ],
    [
        'number' => '2', 
        'target' => '12', 
        'symbol' => '+', 
        'title' => 'Countries', 
    ],
    [
        'number' => '0', 
        'target' => '500', 
        'symbol' => 'K', 
        'title' => 'Students', 
    ],
    [
        'number' => '0', 
        'target' => '80', 
        'symbol' => '+', 
        'title' => 'Instructors', 
    ]
];
@endphp

@foreach ($ctas as $item)
<div class="counter-box text-center">
    <h1 class="text-white lg:text-5xl text-4xl font-semibold mb-2"><span class="counter-value"
            data-target="{{ $item['target'] }}">{{ $item['number'] }}</span>{{ $item['symbol'] }}</h1>
    <h5 class="counter-head text-white uppercase font-medium">{{ $item['title'] }}</h5>
</div>
<!--end counter box-->
@endforeach