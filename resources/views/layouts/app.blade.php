<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Raleway:400,400i,500,500i,600,600i,700,700i|Montserrat:400,400i,500,500i,600,600i,700,700i|" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/slick.css') }}" rel="stylesheet">
    <link href="{{ asset('css/star-rating.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <div id="app">
        <header id="header">
            <div class="container">
                <div class="container-inner">
                    <div class="row align-items-center">
                        <div class="col-12 col-lg-auto">
                            <a href="{{ url('/') }}" class="logo">eduing</a>
                            <button class="hamburger d-lg-none">
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                            </button>
                        </div>
                        <div class="col">
                            <nav class="nav">
                                <ul class="d-flex flex-wrap justify-content-lg-end">
                                    <li class="mr-lg-auto"><a href="#"><i class="icon"><img src="{{ asset('images/category-icon.png') }}" alt="Icon"></i>Categories</a></li>
                                    <li><a href="#">School Access</a></li>
                                    <li><a href="#">Student Access</a></li>
                                    <li><a href="#">Contact us</a></li>
                                    <li><a href="#">About us</a></li>
                                    <li><a href="#">Register</a></li>
                                    <li><a href="#">Login</a></li>
                                    <li>
                                        <div class="language-drop-down btn-group">
                                            <button type="button" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <img src="{{ asset('images/flags/flag_default.png') }}" alt="Flag">
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#">Action</a>
                                                <a class="dropdown-item" href="#">Another action</a>
                                                <a class="dropdown-item" href="#">Something else here</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" href="#">Separated link</a>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            {{--<nav class="navbar navbar-expand-md navbar-light navbar-laravel eduing_nav">--}}
                {{--<div class="container">--}}
                    {{--<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">--}}
                        {{--<span class="navbar-toggler-icon"></span>--}}
                    {{--</button>--}}
                    {{--<a class="navbar-brand" href="{{ url('/') }}">--}}
                    {{--{{ config('app.name', 'Laravel') }}--}}
                    {{--</a>--}}
                    {{--<a class="navbar-brand" href="{{ url('/') }}">--}}
                        {{--<img src="{{ asset('images/logo.png') }}" alt="eduing">--}}
                    {{--</a>--}}

                    {{--<div class="collapse navbar-collapse" id="navbarSupportedContent">--}}
                        {{--<!-- Left Side Of Navbar -->--}}
                        {{--<ul class="navbar-nav mr-auto">--}}

                        {{--</ul>--}}

                        {{--<!-- Right Side Of Navbar -->--}}
                        {{--<ul class="navbar-nav ml-auto">--}}
                            {{--<!-- Authentication Links -->--}}
                            {{--@guest--}}
                                {{--<li class="nav-item {{\Request::route()->getName()=='login'?'active':''}}">--}}
                                    {{--<a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>--}}
                                {{--</li>--}}
                                {{--@if (Route::has('register'))--}}
                                    {{--<li class="nav-item {{\Request::route()->getName()=='register'?'active':''}}">--}}
                                        {{--<a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>--}}
                                    {{--</li>--}}
                                    {{--<li class="nav-item {{\Request::route()->getName()=='registerschool'?'active':''}}">--}}
                                        {{--<a class="nav-link" href="{{ route('registerschool') }}">{{ __('Register Your School') }}</a>--}}
                                    {{--</li>--}}
                                {{--@endif--}}

                            {{--@else--}}
                                {{--<li class="nav-item dropdown">--}}
                                    {{--<a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>--}}
                                        {{--{{ Auth::user()->name }} <span class="caret"></span>--}}
                                    {{--</a>--}}

                                    {{--<div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">--}}
                                        {{--<a class="dropdown-item" href="{{ route('logout') }}"--}}
                                           {{--onclick="event.preventDefault();--}}
                                                     {{--document.getElementById('logout-form').submit();">--}}
                                            {{--{{ __('Logout') }}--}}
                                        {{--</a>--}}

                                        {{--<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">--}}
                                            {{--@csrf--}}
                                        {{--</form>--}}
                                    {{--</div>--}}
                                {{--</li>--}}
                            {{--@endguest--}}
                        {{--</ul>--}}
                    {{--</div>--}}
                {{--</div>--}}
            {{--</nav>--}}
        </header>
        <main id="main">
            @yield('content')
        </main>
        @if(\Request::route()->getName() !== "studentregister" && \Request::route()->getName() !== "schoolregister")
        <footer class="footer">
            <div class="footer-top">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-3 col-lg-2 col-xl-2">
                            <a class="logo" href="{{ url('/') }}">eduing</a>
                        </div>
                        <div class="col-12 col-md-6 col-lg-2 col-xl-3">
                            <ul class="footer-nav">
                                <li><a href="#">Features</a></li>
                                <li><a href="#">Contact Us</a></li>
                                <li><a href="#">Courses</a></li>
                            </ul>
                        </div>
                        <div class="col-12 col-md-3 col-lg-2 col-xl-2">
                            <div class="footer-widget widget-social">
                                <h6>Follow Us</h6>
                                <ul class="social-nav">
                                    <li><a href="#" class="facebook" target="_blank">Facebook</a></li>
                                    <li><a href="#" class="twitter" target="_blank">Twitter</a></li>
                                    <li><a href="#" class="instagram" target="_blank">Instagram</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 col-lg-2 col-xl-2">
                            <div class="footer-widget widget-address">
                                <h6>Contact</h6>
                                <ul class="address-info">
                                    <li><a href="mailto:info@school.com">info@school.com</a></li>
                                    <li><a href="tel:882-587-3025">882-587-3025</a></li>
                                    <li><a href="https://www.google.com/maps" target="_blank">6116 Willa River Suite 610</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 col-lg-4 col-xl-3">
                            <div class="footer-widget widget-newsletter">
                                <h6>Newsletter</h6>
                                <p>Join our weekly mailing list</p>
                                <form class="newsletter-form">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Enter your Email Address">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">Sign Up</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md">
                            <ul>
                                <li><a href="#">Terms and conditions</a></li>
                                <li><a href="#">Legal</a></li>
                                <li><a href="#">Pattents</a></li>
                            </ul>
                        </div>
                        <div class="col-12 col-md text-md-right">
                            <p>©2019 - <a href="{{ url('/') }}">Eduing</a> | All right reserved</p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        @endif
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/star-rating.min.js') }}" defer></script>
    <script src="{{ asset('js/slick.min.js') }}" defer></script>
    <script src="{{ asset('js/jquery.matchHeight-min.js') }}" defer></script>
    <script src="{{ asset('js/masonry.pkgd.min.js') }}" defer></script>
    <script src="{{ asset('js/script.js') }}" defer></script>
</body>
</html>
