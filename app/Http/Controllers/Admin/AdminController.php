<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Session;
class AdminController extends Controller
{
    
   public function index(){
         return view('admin.index');
    }
    public function login(){

        return view('admin.login');
    }

    public function  loginpost(Request $request){

        $data=$request->except('_token');
        $validator = \Validator::make($data, [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $inputs = $request->all();
        if (Auth::attempt(['email' => $inputs['email'], 'password' => $inputs['password']]) && Auth::user()->hasAnyRole(['super_admin','sub_admin'])) {
        	
            // Authentication passed...
            $intended_url = Session::get('url.intended', url('/admin'));
            Session::forget('url.intended');
            return redirect()->to( $intended_url );
        }

        Auth::logout();
        return redirect()->back()->withErrors(['error'=>'Incorrect username or password. Please try again']);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    }

    public function  logout(){
         Auth::logout();
         return redirect(route('admin.login'));
    }
}
