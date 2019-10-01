@extends('layouts.dashboard')

@section('content')
    <div class="container">
        <div class="row">

            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4>Extras
                          
                            <a href="{{route('dashboard.school.create')}}" class="btn btn-primary float-right">New School</a>

                        </h4>
                    </div>

                    <div class="panel-body mt-3">
                        <table class="table">
                            <thead>
                            <tr>
                                <th></th>
                                <th>Name</th> 
                                <th>Category</th>    
                                <th>Email</th>   
                                <th>Phone</th>                      
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($lists as $list)
                                <tr>
                                    <td><img src="{{$list->image}}" width="30" /></td>
                                    <td>{{$list->name}}</td>   
                                    <td>@if($list->category_id!=''){{$list->category->name}}@endif</td>  
                                    <td>{{$list->email}}</td>     
                                    <td>{{$list->mobile}}</td>                         
                                    <th>
                                       <a href="{{route('dashboard.school.edit',$list->id)}}" >Edit</a> | 
                                       <a href="{{route('dashboard.school.delete',$list->id)}}" onclick="return confirm('Are you sure?');">Delete</a>
                                     </th>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{$lists->links()}}
                    </div>
                </div>
            </div>
        </div>
@endsection