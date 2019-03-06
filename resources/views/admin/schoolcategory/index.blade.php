@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row">

            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4>School Categories
                          
                            <a href="{{route('admin.schoolcategory.create')}}" class="btn btn-primary float-right">New Category</a>

                        </h4>
                    </div>

                    <div class="panel-body mt-3">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>                               
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>{{$category->id}}</td>
                                    <td>{{$category->name}}</td>                                   
                                    <th>
                                        <a href="{{route('admin.schoolcategory.edit',$category->id)}}" >Edit</a> 
                                        @role('super_admin')
                                            |
                                            <a href="{{route('admin.schoolcategory.delete',$category->id)}}" onclick="return confirm('Are you sure?');">Delete</a> 
                                        @endrole                                        
                                        
                                    </th>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{$categories->links()}}
                    </div>
                </div>
            </div>
        </div>
@endsection