<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }

     public function test(){

       return view('test');
        
    }
    public function schoolRegister(){

        return view('schoolregister');

    }
    public function studentRegister(){

        return view('studentregister');

    }
    public function CourseProfile(){
        return view('courseprofile');
    }
    public function schoolprofile(){
        return view('schoolprofile');
    }
    public function schools(){
        return view('schools');
    }
    public function schoolslist(){
        return view('schoolslist');
    }
    public function courseslist(){
        return view('courseslist');
    }
    public function contactus(){
        return view('contactus');
    }
}
