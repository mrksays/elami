<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\School;
use Auth;
use App\SchoolAmenities;
use App\SchoolExtras;
class SchoolController extends Controller
{
    public function index(){
        $schools=School::where('owner_id',Auth::id())->orderBy('id','desc')->paginate(20);        
        return view('dashboard.school.index',['lists'=>$schools]);
    }
    public function  create(){
        $model=new School();
        return view('dashboard.school.addedit',['model'=>$model]);
    }

    public function  edit($id,Request $request){
        $model=School::where(['id'=>$id,'owner_id'=>\Auth::id()])->findOrFail($id);
        return view('dashboard.school.addedit',['model'=>$model]);
    }

    public function  delete($id){        
        $model=School::where(['id'=>$id,'owner_id'=>\Auth::id()])->findOrFail($id);
        $model->delete();
       
        return \Redirect::route('dashboard.school.index');
    }
    public function  postschool(Request $request){
        $data=$request->except('_token');
        $validator = \Validator::make($data, [
            'name' => 'required|string|max:255', 
            'category_id'=>'required',
            'teacher_type'=>'required',
            'years_in_market'=>'required',
            'address'=>'required',
            'email'=>'required|email',
            'mobile'=>'required',
            'image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'agree'=>"required"       
           
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if($request->has('id') && $request->input('id')!=''){
            $model=School::find($request->input('id'));
            $model->fill($data);
            $model->save();            
        }else{  
        	$data['owner_id']=Auth::id();          
            $model=School::create($data);            
        }

        SchoolAmenities::where('school_id',$model->id)->delete();
        $amenities=$request->get('amenities');
        foreach($amenities as $amenity){
        	$sa=new SchoolAmenities();
        	$sa->school_id=$model->id;
        	$sa->amenity_id=$amenity;
        	$sa->save();
        }

        SchoolExtras::where('school_id',$model->id)->delete();
        $extras=$request->get('extras');
        foreach($extras as $extra){
        	$se=new SchoolExtras();
        	$se->school_id=$model->id;
        	$se->extra_id=$extra;
        	$se->save();
        }

        if($request->hasFile('image')){   

        	$destinationPath = public_path('/uploads/schools/');
        	@unlink($destinationPath.$model->photo);     
            $image = $request->file('image');
	        $name = time().'.'.$image->getClientOriginalExtension();	       
	        $image->move($destinationPath, $name);
	        $model->photo=$name;
            $model->save();

        }
    
        return \Redirect::route('dashboard.school.index');
    }

}
