<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('index');  
    }

    public function indexTwo()
    {
        return view('index-two');  
    }

    public function indexThree()
    {
        return view('index-three');  
    }

    public function indexFour()
    {
        return view('index-four');  
    }

    public function indexFive()
    {
        return view('index-five');  
    }
}
