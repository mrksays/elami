@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading"> <h4>{{$model->id==''?'Add Extra':'Edit Extra'}}</h4></div>

                    <div class="panel-body">
                        {{ Form::model($model, array('route' => array('admin.extras.addedit', $model->id))) }}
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
