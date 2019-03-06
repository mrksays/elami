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

        $params=['to'=>'hakimullah.thumbsol@gmail.com','subject'=>"Registration Success"];
        $user=\App\User::first();
                  
        Mail::send('emails.register', ['user'=>$user], function ($message) use ($params) {
            $message->from('mail@acrosst2d.com', $params['subject']);
            $message->subject($params['subject']);
            $message->to($params['to']);
            //->cc('bar@example.com');
        });
        die('mail sent');
        
    }

}
