<?php

namespace App\Http\Controllers\Admin;

use App\Extras;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\School;
class SchoolsController extends Controller
{
    public function index(){
        $schools=School::orderBy('id','desc')->paginate(20);        
        return view('admin.schools.index',['lists'=>$schools]);
    }

     public function  approve($id){           
        $model=School::findOrFail($id);
        $model->approved=1;
        $model->approved_date=date('Y-m-d');
        $model->approved_by=\Auth::id();
        $model->save();	   
        return \Redirect::route('admin.schools.index');
    }
    public function  unapprove($id){  
    	$model=School::findOrFail($id);
        $model->approved=0;
        $model->save();	   
        return \Redirect::route('admin.schools.index');
     }

    public function create(){
        $model = new School();
        return view('admin.schools.addedit',['model'=>$model]);
    }
    public function edit($id){
        $model=School::findOrFail($id);
        return view('admin.schools.addedit',['model'=>$model]);
    }
    public function delete($id){
        if(\Auth::user()->hasRole('super_admin')){
            $model=School::findOrFail($id);
            $model->delete();
        }
        return \Redirect::route('admin.schools.index');
    }
    public function postschool(Request $request){
        $data=$request->except('_token');
        $validator = \Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'street_number' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'mobile' => 'required|string|max:255',

        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if($request->has('id') && $request->input('id')!=''){
            $model=School::find($request->input('id'));
            $model->fill($data);
            $model->save();
        }else{
            $model=School::create($data);
        }

        return \Redirect::route('admin.schools.index');
    }
}
