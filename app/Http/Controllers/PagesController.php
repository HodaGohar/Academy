<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function features()
    {
        return view('features');
    }

    public function pricing()
    {
        return view('pricing');
    }

    public function instructors()
    {
        return view('instructors');
    }

    public function faqs()
    {
        return view('faqs');
    }

    public function terms()
    {
        return view('terms');
    }

    public function privacy()
    {
        return view('privacy');
    }

    public function login()
    {
        return view('login');
    }

    public function signup()
    {
        return view('signup');
    }

    public function forgotPassword()
    {
        return view('forgot-password');
    }

    public function resetPassword()
    {
        return view('reset-password');
    }

    public function verificationCode()
    {
        return view('verification-code');
    }
    public function blogs()
    {
        return view('blogs');
    }

    public function blogSidebar()
    {
        return view('blog-sidebar');
    }

    public function blogDetail()
    {
        return view('blog-detail');
    }

    public function comingsoon()
    {
        return view('comingsoon');
    }

    public function maintenance()
    {
        return view('maintenance');
    }

    public function notFound()
    {
        return view('404');
    }
}
