<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SchoolCategory extends Model
{
    protected $table="school_categories";
    public $fillable =['id','name'];

    public static function getAllList(){

    	$items=[''=>'Please select'];
    	$lists=SchoolCategory::all();
    	foreach($lists as $list){
    		$items[$list->id]=$list->name;
    	}
    	return $items;
    }
}
