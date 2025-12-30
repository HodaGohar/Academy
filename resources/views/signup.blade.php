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
                    class="max-w-[600px] w-full p-6 bg-white dark:bg-slate-900 shadow-md shadow-slate-100 dark:shadow-slate-800 rounded-md">
                    <a href="{{ url('/') }}"><img src="{{ asset('assets/images/logo-icon-64.png') }}" alt=""></a>
                    <h5 class="my-6 text-xl font-semibold">أنشىء حسابك</h5>
                    <form id="registerForm" class="text-start">
                        <div class="grid grid-cols-1 sm:grid-cols-2">

                            {{-- الاسم الأول --}}
                            <div class="mb-4 mx-2">
                                <label class="font-semibold" for="fname">الأسم</label>
                                <input id="fname" type="text"
                                    class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800
                                        focus:border-violet-600/30 dark:focus:border-violet-600/30
                                        bg-transparent focus:outline-none rounded-md h-10 mt-3"
                                    placeholder="" required>
                            </div>

                            {{-- الاسم الأخير --}}
                            <div class="mb-4 mx-2">
                                <label class="font-semibold" for="lname">اسم العائلة</label>
                                <input id="lname" type="text"
                                    class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800
                                        focus:border-violet-600/30 dark:focus:border-violet-600/30
                                        bg-transparent focus:outline-none rounded-md h-10 mt-3"
                                    placeholder="" required>
                            </div>

                            {{-- البريد الإلكتروني --}}
                            <div class="mb-4 mx-2">
                                <label class="font-semibold" for="registerEmail">البريد الإلكتروني</label>
                                <input id="registerEmail" type="email"
                                    class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800
                                        focus:border-violet-600/30 dark:focus:border-violet-600/30
                                        bg-transparent focus:outline-none rounded-md h-10 mt-3"
                                    placeholder="name@example.com" required>
                            </div>

                            {{-- كلمة السر --}}
                            <div class="mb-4 mx-2">
                                <label class="font-semibold" for="registerPassword">كلمة السر</label>
                                <input id="registerPassword" type="password"
                                    class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800
                                        focus:border-violet-600/30 dark:focus:border-violet-600/30
                                        bg-transparent focus:outline-none rounded-md h-10 mt-3"
                                    placeholder="••••••••" required>
                            </div>

                            {{-- تأكيد كلمة السر --}}
                            <div class="mb-4 mx-2">
                                <label class="font-semibold" for="registerConfirmPassword">تأكيد كلمة السر</label>
                                <input id="registerConfirmPassword" type="password"
                                    class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800
                                        focus:border-violet-600/30 dark:focus:border-violet-600/30
                                        bg-transparent focus:outline-none rounded-md h-10 mt-3"
                                    placeholder="••••••••" required>
                            </div>

                            {{-- النوع --}}
                            {{-- <div class="mb-4 mx-2">
                                <label class="font-semibold" for="userType">النوع</label>
                                <select id="userType"
                                    class="w-full py-2 px-3 border border-slate-100 dark:border-slate-800
                                        focus:border-violet-600/30 dark:focus:border-violet-600/30
                                        bg-transparent focus:outline-none rounded-md h-10 mt-3"
                                    required>
                                    <option value="">اختر النوع</option>
                                </select>
                            </div> --}}
                            {{-- النوع (radio buttons) --}}
                            <div class="mb-4 mx-2">
                                <label class="font-semibold block mb-2">النوع</label>
                                <div class="flex flex-row sm:flex-row gap-4 mt-5">
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="userType" value="male" class="form-radio text-violet-600" required>
                                        <span class="ms-2">ذكر</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="userType" value="female" class="form-radio text-violet-600" required>
                                        <span class="ms-2">أنثى</span>
                                    </label>
                                </div>
                            </div>

                            {{-- الرسالة --}}
                            <p id="registerError"
                                class="hidden text-red-600 text-sm mb-4 mx-2 opacity-0 transition-opacity duration-300"></p>
                            <div>
                                {{-- زر الإنشاء --}}
                                <button type="submit"
                                    class="h-10 px-5 tracking-wide inline-flex items-center justify-center
                                        font-medium rounded-md bg-secondary text-white w-full">
                                    إنشاء
                                </button>
    
                                <div class="text-center mt-4">
                                    <span class="text-slate-400 me-2">هل لديك حساب بالفعل؟</span>
                                    <a href="{{ url('/login') }}" class="text-black dark:text-white font-bold">تسجيل الدخول</a>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section><!--end section -->

@endsection
@push('scripts')
    @vite('resources/js/pages/register.js')
@endpush
