@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row">

            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4>Extras
                          
                            <a href="{{route('admin.extras.create')}}" class="btn btn-primary float-right">New Extra</a>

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
                            @foreach($schools as $school)
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <th>
                                        <a href="{{route('admin.extras.edit',$list->id)}}" >Edit</a> 
                                        @role('super_admin')
                                            |
                                            <a href="{{route('admin.extras.delete',$list->id)}}" onclick="return confirm('Are you sure?');">Delete</a> 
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
@endsection