<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Amenities;
class AmenitiesController extends Controller
{
   public function index(){
        $lists=Amenities::orderBy('id','desc')->paginate(20);        
        return view('admin.amenities.index',['lists'=>$lists]);
    }
    public function  create(){
        $model=new Amenities();
        return view('admin.amenities.addedit',['model'=>$model]);
    }

    public function  edit($id,Request $request){
        $model=Amenities::findOrFail($id);
        return view('admin.amenities.addedit',['model'=>$model]);
    }

    public function  delete($id){
        if(\Auth::user()->hasRole('super_admin')){
            $model=Amenities::findOrFail($id);
            $model->delete();
        }
        return \Redirect::route('admin.amenities.index');
    }
    public function  postamenity(Request $request){
        $data=$request->except('_token');
        $validator = \Validator::make($data, [
            'name' => 'required|string|max:255',        
           
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if($request->has('id') && $request->input('id')!=''){
            $model=Amenities::find($request->input('id'));
            $model->fill($data);
            $model->save();            
        }else{            
            $model=Amenities::create($data);            
        }

        return \Redirect::route('admin.amenities.index');
    }
}
