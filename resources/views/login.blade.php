<!-- resources/views/login.blade.php -->
@extends('layouts.no-header')

@section('title', 'Login Page')

@section('content')

    <section class="md:h-screen py-36 flex items-center relative bg-no-repeat bg-center bg-cover"
        style="background-image: url('{{ asset('assets/images/bg/2.png') }}');">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black z-2" id="particles-snow"></div>
        <div class="container relative z-3">
            <div class="flex">
                <div
                    class="max-w-[400px] w-full p-6 bg-white dark:bg-slate-900 shadow-md shadow-slate-100 dark:shadow-slate-800 rounded-md">
                    <a href="{{ url('/') }}"><img src="{{ asset('assets/images/logo-icon-64.png') }}" alt=""></a>
                    <h5 class="my-6 text-xl font-semibold">تسجيل الدخول</h5>
                    <form id="loginForm" class="text-start">
                        {{-- email --}}
                        <div class="mb-4">
                            <label class="font-medium" for="LoginEmail">البريد الإلكترونى :</label>
                            <input id="LoginEmail" name="email" type="email"
                                class="w-full py-2 px-3 border rounded-md h-10 mt-3" placeholder="name@example.com"
                                required>
                        </div>

                        <div class="mb-2">
                            <label class="font-medium" for="LoginPassword">كلمة السر :</label>
                            <input id="LoginPassword" name="password" type="password"
                                class="w-full py-2 px-3 border rounded-md h-10 mt-3" placeholder="••••••••" required>
                        </div>

                        <p id="loginError"
                            class="hidden text-red-600 text-sm mb-4 opacity-0 duration-300 transition-opacity"></p>


                        <div class="flex justify-between mb-4">
                            <div class="flex items-center mb-0">
                                <input
                                    class="form-checkbox rounded border-gray-200 dark:border-gray-800 text-violet-600 focus:border-violet-300 focus:ring focus:ring-offset-0 focus:ring-violet-200 focus:ring-opacity-50 me-2"
                                    type="checkbox" value="" id="RememberMe">
                                <label class="form-checkbox-label text-slate-400" for="RememberMe">تذكرنى</label>
                            </div>
                            <p class="text-slate-400 mb-0"><a href="{{ url('/forgot-password') }}" class="text-slate-400">هل
                                    نسيت كلمة السر ؟</a></p>
                        </div>

                        <div class="mb-4">
                            <button type="submit"
                                class="h-10 px-5 inline-flex items-center justify-center font-medium
                                    rounded-md bg-secondary text-white w-full">
                                تسجيل الدخول
                            </button>
                        </div>

                        <div class="text-center">
                            <span class="text-slate-400 me-2">ليس لديك حساب ؟</span> <a href="{{ url('/signup') }}"
                                class="text-black dark:text-white font-bold">اشتراك</a>
                        </div>
                    </form>


                    <p id="loginError" class="text-red-600 mt-4 text-sm hidden"></p>

                </div>
            </div>
        </div>
    </section><!--end section -->

@endsection
@push('scripts')
    @vite('resources/js/pages/login.js')
@endpush
