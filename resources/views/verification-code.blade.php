@extends('layouts.no-header')

@section('title', 'Verification Code Page')

@section('content')

    <section class="md:h-screen py-36 flex items-center relative bg-no-repeat bg-center bg-cover"
        style="background-image: url('{{ asset('assets/images/bg/2.png') }}');">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black z-2" id="particles-snow"></div>
        <div class="container relative z-3">
            <div class="flex justify-right">
                <div
                    class="max-w-[400px] w-full p-6 bg-white dark:bg-slate-900 shadow-md shadow-slate-100 dark:shadow-slate-800 rounded-md">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('assets/images/logo-icon-64.png') }}" alt="">
                    </a>
                    <h5 class="my-6 text-xl font-semibold text-center">أدخل كود التحقق</h5>
                    <div class="grid grid-cols-1">
                        <p class="text-slate-400 mb-6 text-center">تم إرسال كود التحقق إلى بريدك الإلكتروني. من فضلك أدخل
                            الكود المكون من 6 أرقام.</p>

                        <form id="codeForm" class="text-start">
                            <div id="codeInputs" class="grid grid-cols-6 gap-2 mb-6 text-center">
                                @for ($i = 0; $i < 6; $i++)
                                    <input type="text" maxlength="1" data-index="{{ $i }}"
                                        class="w-full py-2 text-center border border-slate-100 dark:border-slate-800
                        focus:border-violet-600/30 dark:focus:border-violet-600/30
                        bg-transparent focus:outline-none rounded-md h-10 text-lg"
                                        placeholder="•">
                                @endfor
                            </div>

                            <p id="codeError"
                                class="hidden text-red-600 text-sm mb-4 opacity-0 transition-opacity duration-300"></p>

                            <button type="submit"
                                class="h-10 px-5 tracking-wide inline-flex items-center justify-center
                 font-medium rounded-md bg-violet-600 text-white w-full">
                                تأكيد
                            </button>

                            <div class="text-center mt-4">
                                <p class="text-slate-400">
                                    لم يصلك الكود؟ <button id="resendBtn" type="button"
                                        class="text-violet-600 font-bold">إعادة الإرسال</button>
                                </p>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
@push('scripts')
    @vite('resources/js/pages/verifyCode.js')
@endpush
