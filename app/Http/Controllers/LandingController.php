<?php

namespace App\Http\Controllers;


class LandingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index(){
       return view('landing.index');
    }
    
}
