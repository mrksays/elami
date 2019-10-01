<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Extras;
class ExtrasController extends Controller
{
    public function index(){
        $lists=Extras::orderBy('id','desc')->paginate(20);        
        return view('admin.extras.index',['lists'=>$lists]);
    }
    public function  create(){
        $model=new Extras();
        return view('admin.extras.addedit',['model'=>$model]);
    }

    public function  edit($id, Request $request){
        $model=Extras::findOrFail($id);
        return view('admin.extras.addedit',['model'=>$model]);
    }

    public function  delete($id){
        if(\Auth::user()->hasRole('super_admin')){
            $model=Extras::findOrFail($id);
            $model->delete();
        }
        return \Redirect::route('admin.extras.index');
    }
    public function  postextras(Request $request){
        $data=$request->except('_token');
        $validator = \Validator::make($data, [
            'name' => 'required|string|max:255',        
           
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if($request->has('id') && $request->input('id')!=''){
            $model=Extras::find($request->input('id'));
            $model->fill($data);
            $model->save();            
        }else{            
            $model=Extras::create($data);            
        }

        return \Redirect::route('admin.extras.index');
    }
}
