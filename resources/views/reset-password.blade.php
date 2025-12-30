<!-- resources/views/signup.blade.php -->
@extends('layouts.no-header')

@section('title', 'Signup Page')

@section('content')

    <section class="md:h-screen py-36 flex items-center relative bg-no-repeat bg-center bg-cover"
        style="background-image: url('{{ asset('assets/images/bg/2.png') }}');">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black z-2" id="particles-snow"></div>
        <div class="container relative z-3">
            <div class="flex">
                <div
                    class="max-w-[400px] w-full p-6 bg-white dark:bg-slate-900 shadow-md shadow-slate-100 dark:shadow-slate-800 rounded-md">
                    <a href="{{ url('/') }}"><img src="{{ asset('assets/images/logo-icon-64.png') }}" alt=""></a>
                    <h5 class="my-6 text-xl font-semibold">إعادة تعيين كلمة المرور</h5>
                    <form id="resetPasswordForm" class="text-start">
                        <div class="grid grid-cols-1">

                            {{-- كلمة السر --}}
                            <div class="mb-4 mx-2">
                                <label class="font-semibold" for="Password">كلمة السر</label>
                                <input id="Password" type="password"
                                    class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800
                                        focus:border-violet-600/30 dark:focus:border-violet-600/30
                                        bg-transparent focus:outline-none rounded-md h-10 mt-3"
                                    placeholder="••••••••" required>
                            </div>

                            {{-- تأكيد كلمة السر --}}
                            <div class="mb-4 mx-2">
                                <label class="font-semibold" for="ConfirmPassword">تأكيد كلمة السر</label>
                                <input id="ConfirmPassword" type="password"
                                    class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800
                                        focus:border-violet-600/30 dark:focus:border-violet-600/30
                                        bg-transparent focus:outline-none rounded-md h-10 mt-3"
                                    placeholder="••••••••" required>
                            </div>


                            {{-- الرسالة --}}
                            <p id="Error"
                                class="hidden text-red-600 text-sm mb-4 mx-2 opacity-0 transition-opacity duration-300"></p>
                            <div>
                                {{-- زر الإنشاء --}}
                                <button type="submit"
                                    class="h-10 px-5 tracking-wide inline-flex items-center justify-center
                                        font-medium rounded-md bg-secondary text-white w-full">
                                    إرسال
                                </button>
    
                                {{-- <div class="text-center mt-4">
                                    <span class="text-slate-400 me-2">هل لديك حساب بالفعل؟</span>
                                    <a href="{{ url('/login') }}" class="text-black dark:text-white font-bold">تسجيل الدخول</a>
                                </div> --}}
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section><!--end section -->

@endsection
@push('scripts')
    @vite('resources/js/pages/resetPassword.js')
@endpush
