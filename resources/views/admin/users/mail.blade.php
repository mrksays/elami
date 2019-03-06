@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading"> <h4>Send Mail</h4></div>

                    <div class="panel-body">

                        @if(session()->has('message.level'))
                            <div class="alert alert-{{ session('message.level') }}">
                                {!! session('message.content') !!}
                            </div>
                        @endif
                       <form action="{{route('admin.users.postmail')}}" method="post">
                        <input type="hidden" name="id" value="{{$model->id}}">
                           {{csrf_field()}}

                        <div class="row ">

                            <div class="col-md-12">
                                <div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">
                                    <label for="subject" class="col-md-4 control-label p-0">Subject</label>

                                    <input id="subject" type="text" class="form-control" name="subject" value="{{ $email->subject }}" required autofocus>

                                    @if ($errors->has('subject'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('subject') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>


                            <div class="col-md-12">
                                <div class="form-group{{ $errors->has('body') ? ' has-error' : '' }}">
                                    <label for="body" class="col-md-4 control-label p-0">Body</label>

                                    <textarea id="body" type="text" class="form-control" rows="12" name="body" required autofocus>{{ $email->body }}</textarea>

                                    @if ($errors->has('body'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('body') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                        </div>

                        <div class="row ">

                        </div>

                        <div class="row justify-content-md-center text-right">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary pull-right">Send</button>
                            </div>
                        </div>

                       </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
