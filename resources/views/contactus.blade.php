<!-- resources/views/contactus.blade.php -->
@extends('layouts.main')

@section('title', 'Contactus Page')

@section('content')

@include('includes.navbar-light')
<!-- Start Hero -->
        <section class="relative table w-full py-32 lg:py-44 bg-no-repeat bg-center bg-cover" style="background-image: url('{{ asset('assets/images/bg/3.jpg') }}');">
            <div class="absolute inset-0 bg-black opacity-80"></div>
            <div class="container relative">
                <div class="grid grid-cols-1 text-center mt-10">
                    <h3 class="md:text-3xl text-2xl md:leading-normal leading-normal font-semibold text-white">تواصل معنا</h3>
                </div><!--end grid-->
            </div><!--end container-->
        </section><!--end section-->
        <div class="relative">
            <div class="shape overflow-hidden z-1 text-white dark:text-slate-900">
                <svg viewBox="0 0 2880 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 48H1437.5H2880V0H2160C1442.5 52 720 0 720 0H0V48Z" fill="currentColor"></path>
                </svg>
            </div>
        </div>
<!-- End Hero -->
@php
$contacts = [
    [
        'icon' => 'iconoir-phone text-3xl', 
        'name' => 'Phone',
        'title' => 'The phrasal sequence of the is now so that many campaign and benefit',
        'info' => '+152 534-468-854'
    ],
    [
        'icon' => 'iconoir-mail text-3xl', 
        'name' => 'Email',
        'title' => 'The phrasal sequence of the is now so that many campaign and benefit',
        'info' => 'contact@example.com'
    ],
    [
        'icon' => 'iconoir-map-pin text-3xl', 
        'name' => 'Location',
        'title' => 'C/54 Northwest Freeway, Suite 558, Houston, USA 485',
        'info' => 'View on Google map'
    ]
];
@endphp

        <!-- Searchbar modal -->
        <dialog id="navbarSearch" class="modal rounded-md shadow dark:shadow-gray-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white w-11/12 max-w-5xl mt-20">
            <div class="relative w-full h-auto">
                <form method="dialog" class="modal-backdrop">
                    <button class="size-5 rounded-md flex justify-center items-center absolute top-0 end-0 btn-ghost"><i data-feather="x" class="size-4"></i></button>
                </form>
                <div class="p-6 text-center">
                    <form class="relative">
                        <i class="iconoir-search text-lg absolute top-2.5 end-0"></i>
                        <input type="text" class="w-full py-2 px-3 bg-transparent focus:outline-none rounded-md pe-6 h-10" name="s" id="searchItem" placeholder="Search...">
                    </form>
                </div>
            </div>
        </dialog>
        <!-- Searchbar modal -->

        <!-- Start Section-->
        <section class="relative lg:py-24 py-16">
            <div class="container relative">
                <div class="grid md:grid-cols-12 grid-cols-1 items-center gap-6">
                    <div class="lg:col-span-7 md:col-span-6">
                        <img src="{{ asset('assets/images/contact.svg') }}" alt="">
                    </div>

                    <div class="lg:col-span-5 md:col-span-6">
                        <div class="lg:me-5">
                            <div class="bg-white dark:bg-slate-900 rounded-md shadow dark:shadow-gray-700 p-6">

                                <h3 class="mb-6 md:text-3xl text-2xl md:leading-normal leading-normal font-semibold">Get in touch !</h3>

                                <form method="POST" action="{{ route('contact.send') }}" name="myForm" id="myForm" onsubmit="return validateForm()">
                                    @csrf
                                    <p class="mb-0" id="error-msg"></p>
                                    <div id="simple-msg"></div>
                                    <div class="grid lg:grid-cols-12 lg:gap-6">
                                        <div class="lg:col-span-6 mb-5">
                                            <label for="name" class="font-medium">Your Name:</label>
                                            <input name="name" id="name" type="text" class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800 focus:border-violet-600/30 dark:focus:border-violet-600/30 bg-transparent focus:outline-none rounded-md h-10 mt-2" placeholder="Name :">
                                        </div>
        
                                        <div class="lg:col-span-6 mb-5">
                                            <label for="email" class="font-medium">Your Email:</label>
                                            <input name="email" id="email" type="email" class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800 focus:border-violet-600/30 dark:focus:border-violet-600/30 bg-transparent focus:outline-none rounded-md h-10 mt-2" placeholder="Email :">
                                        </div>
                                    </div>
    
                                    <div class="grid grid-cols-1">
                                        <div class="mb-5">
                                            <label for="subject" class="font-medium">Your Question:</label>
                                            <input name="subject" id="subject" class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800 focus:border-violet-600/30 dark:focus:border-violet-600/30 bg-transparent focus:outline-none rounded-md h-10 mt-2" placeholder="Subject :">
                                        </div>
    
                                        <div class="mb-5">
                                            <label for="comments" class="font-medium">Your Comment:</label>
                                            <textarea name="comments" id="comments" class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800 focus:border-violet-600/30 dark:focus:border-violet-600/30 bg-transparent focus:outline-none rounded-md h-28 mt-2 textarea" placeholder="Message :"></textarea>
                                        </div>
                                    </div>
                                    <button type="submit" id="submit" name="send" class="h-10 px-5 tracking-wide inline-flex items-center justify-center font-medium rounded-md bg-violet-600 text-white">Send Message</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!--end container-->
            
            <div class="container relative lg:mt-24 mt-16">
                <div class="grid grid-cols-1 lg:grid-cols-3 md:grid-cols-2 gap-6">

                @foreach ($contacts as $item)
                    <div class="text-center px-6">
                        <div class="size-16 bg-violet-600/5 text-violet-600 rounded-2xl flex align-middle justify-center items-center shadow-sm mx-auto">
                            <i class="{{ $item['icon'] }}"></i>
                        </div>

                        <div class="content mt-4">
                            <h5 class="text-lg font-semibold">{{ $item['name'] }}</h5>
                            <p class="text-slate-400 mt-3">{{ $item['title'] }}</p>
                            
                            <div class="mt-4">
                                <a href="tel:+152534-468-854" class="btn btn-link text-violet-600 hover:text-violet-600 after:bg-violet-600 transition duration-500">{{ $item['info'] }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
                    
                </div><!--end grid-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- End Section-->

@endsection 

