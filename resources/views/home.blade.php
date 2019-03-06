@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row ">
       
                <h3 >Landing Page</h3>

                <div class="col-md-12">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @auth
                        You are logged in!
                    @endauth
                    
                </div>
            
    </div>
</div>
@endsection
