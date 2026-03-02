<?php

namespace App\Http\Controllers;

abstract class arghController extends Controller
{
    public function index()
    {
        return view('argh');
    }

    public function about()
    {
        return view('about');
    }

}
    