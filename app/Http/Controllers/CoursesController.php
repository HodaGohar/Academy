<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CoursesController extends Controller
{
    public function grid()
    {
        return view('grid');
    }

    public function gridSidebar()
    {
        return view('grid-sidebar');
    }

    public function list()
    {
        return view('list');
    }

    public function listSidebar()
    {
        return view('list-sidebar');
    }

    public function youtubeListing()
    {
        return view('youtube-listing');
    }

    public function videoListing()
    {
        return view('video-listing');
    }

    public function courseDetail()
    {
        return view('course-detail');
    }

    public function courseDetailTwo()
    {
        return view('course-detail-two');
    }
}
