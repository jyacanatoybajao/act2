<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        return view('Home');
    }
    public function about() {
        return view('about');
    }   
    public function contact() {
        return view('contact');
    }
    public function login() {
        return view('login');
}
}