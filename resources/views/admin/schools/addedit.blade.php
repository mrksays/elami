@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading"> <h4>{{$model->id==''?'Add School':'Edit School'}}</h4></div>

                    <div class="panel-body">
                        {{ Form::model($model, array('route' => array('admin.school.addedit', $model->id))) }}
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
                                    {{ Form::label('email', 'Email') }}
                                    {{ Form::text('email',null,['class'=>'form-control ','placeholder'=>'email']) }}
                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group {{ $errors->has('address') ? ' is-invalid' : '' }}">
                                    {{ Form::label('address', 'Address') }}
                                    {{ Form::text('address',null,['class'=>'form-control ','placeholder'=>'address']) }}
                                    @if ($errors->has('address'))
                                        <span class="invalid-feedback">
                                            <strong>{{ $errors->first('address') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group {{ $errors->has('street_number') ? ' is-invalid' : '' }}">
                                    {{ Form::label('street_number', 'Street Number') }}
                                    {{ Form::text('street_number',null,['class'=>'form-control ','placeholder'=>'Street Number']) }}
                                    @if ($errors->has('street_number'))
                                        <span class="invalid-feedback">
                                            <strong>{{ $errors->first('street_number') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group {{ $errors->has('city') ? ' is-invalid' : '' }}">
                                    {{ Form::label('city', 'City') }}
                                    {{ Form::text('city',null,['class'=>'form-control ','placeholder'=>'City']) }}
                                    @if ($errors->has('city'))
                                        <span class="invalid-feedback">
                                            <strong>{{ $errors->first('city') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group {{ $errors->has('mobile') ? ' is-invalid' : '' }}">
                                    {{ Form::label('mobile', 'Mobile #') }}
                                    {{ Form::text('mobile',null,['class'=>'form-control ','placeholder'=>'mobile']) }}
                                    @if ($errors->has('mobile'))
                                        <span class="invalid-feedback">
                                            <strong>{{ $errors->first('mobile') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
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
