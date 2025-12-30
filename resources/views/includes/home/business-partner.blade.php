@php
$business = [
    ['img' => 'assets/images/client/amazon.svg'],
    ['img' => 'assets/images/client/google.svg'],
    ['img' => 'assets/images/client/lenovo.svg'],
    ['img' => 'assets/images/client/paypal.svg'],
    ['img' => 'assets/images/client/shopify.svg'],
    ['img' => 'assets/images/client/spotify.svg']
];
@endphp

@foreach ($business as $item)
<div class="mx-auto py-4">
    <img src="{{ asset($item['img']) }}" class="h-6" alt="">
</div>
@endforeach
                   