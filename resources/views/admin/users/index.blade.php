@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row">

            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4>Users
                          
                            <a href="{{route('admin.users.create')}}" class="btn btn-primary float-right">New User</a>

                        </h4>
                    </div>

                    <div class="panel-body mt-3">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>
                               
                                <th>Email</th>
                                <th>Created Date</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>{{$user->id}}</td>
                                    <td>{{$user->name}}</td>
                                    <td>{{$user->email}}</td>
                                    <td>{{$user->created_at}}</td>
                                    <th>
                                        <a href="{{route('admin.users.edit',$user->id)}}" >Edit</a> 
                                        @role('super_admin')
                                            |
                                            <a href="{{route('admin.users.delete',$user->id)}}" onclick="return confirm('Are you sure?');">Delete</a> 
                                        @endrole                                        
                                        
                                    </th>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{$users->links()}}
                    </div>
                </div>
            </div>
        </div>
@endsection