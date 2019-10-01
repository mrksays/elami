<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
class UsersController extends Controller
{
    public function index(){
        $users=User::role(['sub_admin','school_admin','user'])->orderBy('id','desc')->paginate(20);        
        return view('admin.users.index',['users'=>$users]);
    }
    public function  create(){
        $model=new User();
        return view('admin.users.addedit',['model'=>$model]);
    }

    public function  edit($id,Request $request){
        $model=User::findOrFail($id);
        return view('admin.users.addedit',['model'=>$model]);
    }

    public function  delete($id){
        if(\Auth::user()->hasRole('super_admin')){
            $model=User::findOrFail($id);
            $model->delete();
        }
        return \Redirect::route('admin.users.index');
    }
    public function  postusers(Request $request){
        $data=$request->except('_token');
        $validator = \Validator::make($data, [
            'name' => 'required|string|max:255',          
            'email' => $data['id']=='' ?'required|string|email|max:255|unique:users':'',
            'password' => $data['id']=='' ?'required|string|min:6|confirmed':'',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if($request->has('id') && $request->input('id')!=''){
            $user=User::find($request->input('id'));
            $user->fill($data);
            $user->save();            
        }else{
            $data['password'] = bcrypt($data['password']);
            $user=User::create($data);
            $user->assignRole('sub_admin');
        }

        return \Redirect::route('admin.users.index');
    }


   }
