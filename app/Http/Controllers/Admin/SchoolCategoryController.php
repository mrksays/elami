<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\SchoolCategory;
class SchoolCategoryController extends Controller
{
    public function index(){
        $categories=SchoolCategory::orderBy('id','desc')->paginate(20);        
        return view('admin.schoolcategory.index',['categories'=>$categories]);
    }
    public function  create(){
        $model=new SchoolCategory();
        return view('admin.schoolcategory.addedit',['model'=>$model]);
    }

    public function  edit($id,Request $request){
        $model=SchoolCategory::findOrFail($id);
        return view('admin.schoolcategory.addedit',['model'=>$model]);
    }

    public function  delete($id){
        if(\Auth::user()->hasRole('super_admin')){
            $model=SchoolCategory::findOrFail($id);
            $model->delete();
        }
        return \Redirect::route('admin.schoolcategory.index');
    }
    public function  postusers(Request $request){
        $data=$request->except('_token');
        $validator = \Validator::make($data, [
            'name' => 'required|string|max:255',        
           
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if($request->has('id') && $request->input('id')!=''){
            $model=SchoolCategory::find($request->input('id'));
            $model->fill($data);
            $model->save();            
        }else{            
            $model=SchoolCategory::create($data);            
        }

        return \Redirect::route('admin.schoolcategory.index');
    }
}
