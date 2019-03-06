@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading"> <h4>{{$model->id==''?'Add User':'Edit User'}}</h4></div>

                    <div class="panel-body">
                        {{ Form::model($model, array('route' => array('admin.users.addedit', $model->id))) }}
                        <input type="hidden" name="id" value="{{$model->id}}">

                        <div class="row ">

                            <div class="col-md-12">
                                <div class="form-group {{ $errors->has('name') ? ' is-invalid' : '' }}">
                                    {{ Form::label('name', 'Name') }}
                                    {{ Form::text('name',null,['class'=>'form-control ','placeholder'=>'Enter Name']) }}
                                    @if ($errors->has('name'))
                                        <span class="invalid-feedback">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                          



                            <div class="col-md-12">
                                <div class="form-group {{ $errors->has('email') ? ' is-invalid' : '' }}">
                                    {{ Form::label('email', 'Email Address') }}
                                    {{ Form::text('email',null,['class'=>'form-control ','placeholder'=>'Enter Email',$model->id!=''?'disabled':'']) }}
                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if($model->id=='')
                            <div class="col-md-6">
                                <div class="form-group {{ $errors->has('password') ? ' is-invalid' : '' }}">
                                    {{ Form::label('password', 'Password') }}
                                    {{ Form::password('password',['class'=>'form-control ','placeholder'=>'Enter Password']) }}
                                    @if ($errors->has('password'))
                                        <span class="invalid-feedback">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group {{ $errors->has('password_confirmation') ? ' is-invalid' : '' }}">
                                    {{ Form::label('password_confirmation', 'Confirm Password') }}
                                    {{ Form::password('password_confirmation',['class'=>'form-control ','placeholder'=>'Re Enter Password']) }}
                                    @if ($errors->has('password_confirmation'))
                                        <span class="invalid-feedback">
                                            <strong>{{ $errors->first('password_confirmation') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                                @endif

                        </div>

                        <div class="row ">

                        </div>

                        <div class="row justify-content-md-center">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary pull-right">Submit</button>
                            </div>
                        </div>

                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
