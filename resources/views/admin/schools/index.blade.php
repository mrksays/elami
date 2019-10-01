@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row">

            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4>Schools
                          
                            <a href="{{route('admin.School.create')}}" class="btn btn-primary float-right">New School</a>

                        </h4>
                    </div>
                    <div class="panel-body mt-3">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>                               
                                <th>Email</th>
                                <th>Address</th>
                                <th>Street #</th>
                                <th>City</th>
                                <th>Mobile</th>
                                <th>Created Date</th>

                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($lists as $list)
                                <tr>
                                    <td>{{$list->id}}</td>
                                    <td>{{$list->name}}</td>                                   
                                    <td>{{$list->email}}</td>
                                    <td>{{$list->address}}</td>
                                    <td>{{$list->street_number}}</td>
                                    <td>{{$list->city}}</td>
                                    <td>{{$list->mobile}}</td>
                                    <td>{{$list->created_at}}</td>
                                    <th>
                                        <a href="{{route('admin.school.edit',$list->id)}}" >Edit</a>
                                        @role('super_admin')
                                            |
                                            <a href="{{route('admin.school.delete',$list->id)}}" onclick="return confirm('Are you sure?');">Delete</a>
                                        @endrole                                        
                                        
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
    </div>
@endsection