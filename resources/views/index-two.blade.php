<!-- resources/views/index-two.blade.php -->
@extends('layouts.main')

@section('title', 'Index-Two Page')

@section('content')

@include('includes.navbar-light') 
        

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

        <!-- Start Hero -->
        <section class="relative md:py-24 py-16 bg-gradient">
            <div class="absolute inset-0 bg-no-repeat bg-top bg-cover opacity-20" style="background-image: url('{{ asset('assets/images/bg/bg.png') }}');"></div>
            <div class="container relative">
                <div class="grid grid-cols-1 text-center mt-12">
                    <span class="text-yellow-400 font-semibold mb-3 uppercase">#التعليم الإلكتروني</span>
                    <h1 class="font-bold lg:leading-normal leading-normal tracking-wide text-4xl lg:text-5xl text-white mb-5">ابحث عن أفضل الدورات التدريبية <br> من أجل مستقبلك المشرق</h1>
                    <p class="text-white/50 text-lg max-w-xl mx-auto">اكتشف عالمًا من المعرفة والفرص مع منصتنا التعليمية وابدأ مسيرة مهنية جديدة.</p>
                    
                    <div class="mt-6">
                        <a href="" class="h-12 px-6 tracking-wide inline-flex items-center justify-center font-medium rounded-md bg-primary text-white">عرض الدورات <i class="mdi mdi-arrow-left align-middle ms-1"></i></a>
                    </div>
                </div><!--end grid-->
            </div><!--end container-->

            <div class="container-fluid relative mt-10">
                <div class="grid grid-cols-5 items-center lg:gap-4 md:gap-2 gap-1 xl:mx-36 mx-3">
                    <div>
                        <img src="{{ asset('assets/images/home/1.jpg') }}" class="rounded-md shadow shadow-white/30" alt="">
                    </div>

                    <div class="grid md:grid-cols-1 grid-cols-1 lg:gap-4 md:gap-2 gap-1">
                        <div>
                            <img src="{{ asset('assets/images/home/2.jpg') }}" class="rounded-md shadow shadow-white/30" alt="">
                        </div>

                        <div>
                            <img src="{{ asset('assets/images/home/3.jpg') }}" class="rounded-md shadow shadow-white/30" alt="">
                        </div>
                    </div>

                    <div>
                        <img src="{{ asset('assets/images/home/4.jpg') }}" class="rounded-md shadow shadow-white/30" alt="">
                    </div>

                    <div class="grid md:grid-cols-1 grid-cols-1 lg:gap-4 md:gap-2 gap-1">
                        <div>
                            <img src="{{ asset('assets/images/home/5.jpg') }}" class="rounded-md shadow shadow-white/30" alt="">
                        </div>

                        <div>
                            <img src="{{ asset('assets/images/home/6.jpg') }}" class="rounded-md shadow shadow-white/30" alt="">
                        </div>
                    </div>

                    <div>
                        <img src="{{ asset('assets/images/home/7.jpg') }}" class="rounded-md shadow shadow-white/30" alt="">
                    </div>
                </div>
            </div>
        </section><!--end section-->
        <!-- End Hero -->

        <!-- Start -->
        <section class="relative md:py-24 py-16">
            <div class="container relative">
                <div class="grid grid-cols-1 pb-6 text-center">
                    <span class="text-violet-600 font-semibold mb-3 uppercase">الفئات</span>
                    <h4 class="mb-6 md:text-3xl text-2xl md:leading-normal leading-normal font-semibold">استكشف أكثر من 1500 دورة تعليمية</h4>

                    <p class="text-slate-400 max-w-xl mx-auto">اكتشف عالمًا من المعرفة والفرص مع منصتنا التعليمية وابدأ مسيرة مهنية جديدة.</p>
                </div><!--end grid-->

                <div class="grid xl:grid-cols-4 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 mt-6 gap-6">
                    
                    <!-- includes/home/categories.blade.php -->
                    @include('includes.home.categories')

                </div><!--end grid-->
            </div><!--end container-->

            <div class="container relative md:mt-24 mt-16">
                <div class="grid md:grid-cols-12 grid-cols-1 items-center gap-6">
                    <div class="lg:col-span-6 md:col-span-7">
                        <div class="relative">
                            <div class="relative md:shrink-0 lg:me-0 me-10">
                                <img class="object-cover md:w-96 w-84 h-[500px] rounded-lg shadow-md dark:shadow-gyay-700" src="{{ asset('assets/images/course/1.jpg') }}" alt="">
                            </div>

                            <div class="absolute bottom-10 lg:end-6 end-0">
                                <div class="relative z-1 top-10 xl:text-start lg:text-end text-end">
                                    <a href="#!" data-type="youtube" data-id="yba7hPeTSjk" class="lightbox size-20 rounded-full shadow-md dark:shadow-gyay-700 inline-flex items-center justify-center bg-violet-600 text-white">
                                        <i class="mdi mdi-play inline-flex items-center justify-center text-2xl"></i>
                                    </a>
                                </div>
    
                                <div class="relative md:shrink-0">
                                    <img class="object-cover size-48 rounded-lg shadow-md dark:shadow-gyay-700" src="{{ asset('assets/images/course/4.jpg') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div><!--end col-->

                    <div class="lg:col-span-6 md:col-span-5">
                        <span class="text-violet-600 font-semibold mb-3 uppercase">قصتنا</span>
                        <h4 class="mb-4 md:text-3xl text-2xl md:leading-normal leading-normal font-semibold">الوصول إلى التعلم <br> في أي وقت وفي أي مكان</h4>
                        <p class="text-slate-400 max-w-xl mx-auto"></p>

                        <div class="grid md:grid-cols-2 mt-4">
                            <ul class="list-none">
                                <li class="mt-2 text-[16px]"><i class="mdi mdi-circle-medium"></i> <span class="text-slate-400">توقيت مرن</span></li>
                                <li class="mt-2 text-[16px]"><i class="mdi mdi-circle-medium"></i> <span class="text-slate-400">التعلم السهل</span></li>
                            </ul>

                            <ul class="list-none">
                                <li class="mt-2 text-[16px]"><i class="mdi mdi-circle-medium"></i> <span class="text-slate-400">بسعر معقول</span></li>
                                <li class="mt-2 text-[16px]"><i class="mdi mdi-circle-medium"></i> <span class="text-slate-400">من الطراز العالمي</span></li>
                            </ul>
                        </div>

                        <div class="mt-6">
                            <a href="" class="h-10 px-5 tracking-wide inline-flex items-center justify-center font-medium rounded-md bg-violet-600/10 hover:bg-violet-600 text-violet-600 hover:text-white">تعلم أكثر <i class="mdi mdi-arrow-left align-middle ms-1"></i></a>
                        </div>
                    </div><!--end col-->
                </div><!--end grid-->
            </div><!--end container-->

            <div class="container relative md:mt-24 mt-16">
                <div class="grid grid-cols-1 pb-6 text-center">
                    <span class="text-violet-600 font-semibold mb-3 uppercase">الدورات التعليمية</span>
                    <h4 class="mb-6 md:text-3xl text-2xl md:leading-normal leading-normal font-semibold">استكشف أفضل دوراتنا التعليمية</h4>

                    <p class="text-slate-400 max-w-xl mx-auto">اكتشف عالمًا من المعرفة والفرص مع منصتنا التعليمية عبر الإنترنت وابدأ مسيرة مهنية جديدة.</p>
                </div><!--end grid-->

                <div class="grid grid-cols-1 relative mt-3">
                    <div class="tiny-home-slide-three">
                        
                        <!-- includes/home/courses2.blade.php -->
                        @include('includes.home.courses2')

                    </div><!--end tiny slider-->
                </div><!--end grid-->

                <div class="grid md:grid-cols-12 grid-cols-1 mt-6">
                    <div class="md:col-span-12 text-center">
                        <a href="{{ url('/grid') }}" class="text-slate-400 hover:text-violet-600 duration-500 ease-in-out">شاهد المزيد من الدورات <i class="mdi mdi-arrow-left align-middle"></i></a>
                    </div>
                </div><!--end grid-->
            </div><!--end conatiner-->

            <div class="container relative lg:mt-24 mt-16">
                <div class="grid grid-cols-1 pb-6 text-center">
                    <span class="text-violet-600 font-semibold mb-3 uppercase">الخدمات</span>
                    <h4 class="mb-6 md:text-3xl text-2xl md:leading-normal leading-normal font-semibold">اكتشف الميزات القوية</h4>

                    <p class="text-slate-400 max-w-xl mx-auto">اكتشف عالمًا من المعرفة والفرص مع منصتنا التعليمية عبر الإنترنت وابدأ مسيرة مهنية جديدة.</p>
                </div><!--end grid-->

                <div class="grid lg:grid-cols-4 md:grid-cols-2 grid-cols-1 mt-6 gap-6">
                    
                    <!-- includes/home/features.blade.php -->
                    @include('includes.home.features')

                </div>
            </div><!--end container-->
        </section><!--end section-->
        <!-- End -->

        <!-- Start CTA -->
        {{-- <section class="relative py-24 bg-no-repeat bg-center bg-fixed bg-cover" style="background-image: url('{{ asset('assets/images/bg/2.jpg') }}');">
            <div class="absolute inset-0 bg-black/60"></div>
            <div class="container relative">
                <div class="grid lg:grid-cols-12 grid-cols-1 md:text-start text-center justify-center">
                    <div class="lg:col-start-2 lg:col-span-10">
                        <div class="grid md:grid-cols-4 sm:grid-cols-2 grid-cols-2 items-center gap-6">
                            @include('includes.home.cta')
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}
        <!-- End CTA -->

        <!-- Start -->
        <section class="relative lg:py-24 py-16">
            <div class="container relative">
                <div class="grid grid-cols-1 pb-6 text-center">
                    <span class="text-violet-600 font-semibold mb-3 uppercase">المعلمون</span>
                    <h4 class="mb-6 md:text-3xl text-2xl md:leading-normal leading-normal font-semibold">مدربين خبراء</h4>

                    <p class="text-slate-400 max-w-xl mx-auto">اكتشف عالمًا من المعرفة والفرص مع منصتنا التعليمية عبر الإنترنت وابدأ مسيرة مهنية جديدة.</p>
                </div><!--end grid-->

                <div class="grid lg:grid-cols-4 md:grid-cols-2 grid-cols-1 mt-6 gap-6">
                    
                    <!-- includes/home/instructors.blade.php -->
                    @include('includes.home.instructors')

                </div><!--end grid-->
            </div><!--end container-->

            {{-- <div class="container relative lg:mt-24 mt-16">
                <div class="grid grid-cols-1 pb-8 text-center">
                    <span class="text-violet-600 font-semibold mb-3 uppercase">Reviews</span>
                    <h3 class="mb-6 md:text-3xl text-2xl md:leading-normal leading-normal font-semibold">What Our Students Say ?</h3>

                    <p class="text-slate-400 max-w-xl mx-auto">Discover a world of knowledge and opportunities with our online education platform pursue a new career.</p>
                </div>

                <div class="flex justify-center relative mt-6">
                    <div class="relative w-full">
                        <div class="tiny-three-item">
                            @include('includes.home.reviews')
                        </div>
                    </div>
                </div>
            </div> --}}
        </section><!--end section-->
        <!-- End -->

@endsection 