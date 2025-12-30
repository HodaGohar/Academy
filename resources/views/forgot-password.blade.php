<!-- resources/views/forgot-password.blade.php -->
@extends('layouts.no-header')

@section('title', 'Forgot-Password Page')

@section('content')

        <section class="md:h-screen py-36 flex items-center relative bg-no-repeat bg-center bg-cover" style="background-image: url('{{ asset('assets/images/bg/2.png') }}');">
            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black z-2" id="particles-snow"></div>
            <div class="container relative z-3">
                <div class="flex">
                    <div class="max-w-[400px] w-full p-6 bg-white dark:bg-slate-900 shadow-md shadow-slate-100 dark:shadow-slate-800 rounded-md">
                        <a href="{{ url('/') }}"><img src="{{ asset('assets/images/logo-icon-64.png') }}" alt=""></a>
                        <h5 class="my-6 text-xl font-semibold">إعادة تعيين كلمة المرور الخاصة بك</h5>
                        <div class="grid grid-cols-1">
                            <p class="text-slate-400 mb-6">يرجى إدخال بريدك الإلكتروني. سيصلك رابط لإنشاء كلمة مرور جديدة عبر البريد الإلكتروني.</p>
                            <form class="text-start">
                                <div class="grid grid-cols-1">
                                    <div class="mb-4">
                                        <label class="font-medium" for="LoginEmail">البريد الإلكتروني</label>
                                        <input id="LoginEmail" type="email" class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800 focus:border-violet-600/30 dark:focus:border-violet-600/30 bg-transparent focus:outline-none rounded-md h-10 mt-3" placeholder="name@example.com">
                                    </div>

                                    <div class="mb-4">
                                        <a href="" class="h-10 px-5 tracking-wide inline-flex items-center justify-center font-medium rounded-md bg-violet-600 text-white w-full">إرسال</a>
                                    </div>

                                    <div class="text-center">
                                        <span class="text-slate-400 me-2">تذكر كلمة المرور الخاصة بك ؟ </span><a href="{{ url('/login') }}" class="text-black dark:text-white font-bold">تسجيل الدخول</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--end section -->

@endsection