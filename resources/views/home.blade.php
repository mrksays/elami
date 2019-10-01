@extends('layouts.app')

@section('content')
{{--<div class="container">--}}
    {{--<div class="row ">--}}
       {{----}}
                {{--<h3 >Landing Page Bismaiallah</h3>--}}

                {{--<div class="col-md-12">--}}
                    {{--@if (session('status'))--}}
                        {{--<div class="alert alert-success" role="alert">--}}
                            {{--{{ session('status') }}--}}
                        {{--</div>--}}
                    {{--@endif--}}

                    {{--@auth--}}
                        {{--You are logged in!--}}
                    {{--@endauth--}}
                    {{----}}
                {{--</div>--}}
            {{----}}
    {{--</div>--}}
{{--</div>--}}
<section class="hero-section">
    <div class="container">
        <form class="search-form">
            <h1>Go ahead with your Education</h1>
            <div class="search-wrapper">
                <input type="text" name="search" placeholder="What would you like to learn?" class="form-control">
                <button type="button" class="btn btn-primary"><img src="{{ asset('images/search-icon.png') }}" alt="Icon"></button>
            </div>
        </form>
        <div class="feature-wrapper row justify-content-between">
            <div class="col-3 col-xl-auto">
                <div class="feature d-flex align-items-xl-center">
                    <i class="icon"><img src="{{ asset('images/icon-school.png') }}" alt="Icon"></i>
                    <span>Best schools & Courses</span>
                </div>
            </div>
            <div class="col-3 col-xl-auto">
                <div class="feature d-flex align-items-xl-center">
                    <i class="icon"><img src="{{ asset('images/icon-box.png') }}" alt="Icon"></i>
                    <span>Easily Compare</span>
                </div>
            </div>
            <div class="col-3 col-xl-auto">
                <div class="feature d-flex align-items-xl-center">
                    <i class="icon"><img src="{{ asset('images/icon-book.png') }}" alt="Icon"></i>
                    <span>Request information</span>
                </div>
            </div>
            <div class="col-3 col-xl-auto">
                <div class="feature d-flex flex-c align-items-xl-center">
                    <i class="icon"><img src="{{ asset('images/icon-time.png') }}" alt="Icon"></i>
                    <span>Find Last minute deals</span>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="courses-section">
    <div class="container">
        <h2>Popular Courses</h2>
        <div class="courses-carousel">
            <div class="item">
                <div class="course">
                    <a href="#">
                        <div class="image-wrapper">
                            <img src="{{ asset('images/courses/img-1.jpg') }}" alt="image">
                            <div class="badge">Last minute deal</div>
                        </div>
                        <div class="details">
                            <h6 class="institute-name">Winchester College</h6>
                            <h5 class="name">The Complete Video Production Bootcamp</h5>
                            <div class="price-wrapper">
                                <div class="price">
                                    <strong class="new_price"><span>$</span>100.0</strong>
                                    <span class="old_price"><span>$</span>150.00</span>
                                </div>
                                <div class="rating">
                                    <input name="course_rating" class="default_rating rating-loading" value="4">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="item">
                <div class="course">
                    <a href="#">
                        <div class="image-wrapper">
                            <img src="{{ asset('images/courses/img-2.jpg') }}" alt="image">
                        </div>
                        <div class="details">
                            <h6 class="institute-name">Tonbridge School</h6>
                            <h5 class="name">Complete Guitar System - Beginner to Advanced</h5>
                            <div class="price-wrapper">
                                <div class="price">
                                    <strong class="new_price"><span>$</span>100.0</strong>
                                    <span class="old_price"><span>$</span>150.00</span>
                                </div>
                                <div class="rating">
                                    <input name="course_rating" class="default_rating rating-loading" value="4">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="item">
                <div class="course">
                    <a href="#">
                        <div class="image-wrapper">
                            <img src="{{ asset('images/courses/img-3.jpg') }}" alt="image">
                            <div class="badge">Last minute deal</div>
                        </div>
                        <div class="details">
                            <h6 class="institute-name">Wycombe Abbey</h6>
                            <h5 class="name">Beginner Nikon Digital SLR (DSLR) Photography</h5>
                            <div class="price-wrapper">
                                <div class="price">
                                    <strong class="new_price"><span>$</span>100.0</strong>
                                    <span class="old_price"><span>$</span>150.00</span>
                                </div>
                                <div class="rating">
                                    <input name="course_rating" class="default_rating rating-loading" value="4">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="item">
                <div class="course">
                    <a href="#">
                        <div class="image-wrapper">
                            <img src="{{ asset('images/courses/img-4.jpg') }}" alt="image">
                        </div>
                        <div class="details">
                            <h6 class="institute-name">Winchester College</h6>
                            <h5 class="name">Life Coaching Certificate Course </h5>
                            <div class="price-wrapper">
                                <div class="price">
                                    <strong class="new_price"><span>$</span>100.0</strong>
                                    <span class="old_price"><span>$</span>150.00</span>
                                </div>
                                <div class="rating">
                                    <input name="course_rating" class="default_rating rating-loading" value="4">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="item">
                <div class="course">
                    <a href="#">
                        <div class="image-wrapper">
                            <img src="{{ asset('images/courses/img-1.jpg') }}" alt="image">
                            <div class="badge">Last minute deal</div>
                        </div>
                        <div class="details">
                            <h6 class="institute-name">Winchester College</h6>
                            <h5 class="name">The Complete Video Production Bootcamp</h5>
                            <div class="price-wrapper">
                                <div class="price">
                                    <strong class="new_price"><span>$</span>100.0</strong>
                                    <span class="old_price"><span>$</span>150.00</span>
                                </div>
                                <div class="rating">
                                    <input name="course_rating" class="default_rating rating-loading" value="4">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="item">
                <div class="course">
                    <a href="#">
                        <div class="image-wrapper">
                            <img src="{{ asset('images/courses/img-2.jpg') }}" alt="image">
                        </div>
                        <div class="details">
                            <h6 class="institute-name">Tonbridge School</h6>
                            <h5 class="name">Complete Guitar System - Beginner to Advanced</h5>
                            <div class="price-wrapper">
                                <div class="price">
                                    <strong class="new_price"><span>$</span>100.0</strong>
                                    <span class="old_price"><span>$</span>150.00</span>
                                </div>
                                <div class="rating">
                                    <input name="course_rating" class="default_rating rating-loading" value="4">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="item">
                <div class="course">
                    <a href="#">
                        <div class="image-wrapper">
                            <img src="{{ asset('images/courses/img-3.jpg') }}" alt="image">
                            <div class="badge">Last minute deal</div>
                        </div>
                        <div class="details">
                            <h6 class="institute-name">Wycombe Abbey</h6>
                            <h5 class="name">Beginner Nikon Digital SLR (DSLR) Photography</h5>
                            <div class="price-wrapper">
                                <div class="price">
                                    <strong class="new_price"><span>$</span>100.0</strong>
                                    <span class="old_price"><span>$</span>150.00</span>
                                </div>
                                <div class="rating">
                                    <input name="course_rating" class="default_rating rating-loading" value="4">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="item">
                <div class="course">
                    <a href="#">
                        <div class="image-wrapper">
                            <img src="{{ asset('images/courses/img-4.jpg') }}" alt="image">
                        </div>
                        <div class="details">
                            <h6 class="institute-name">Winchester College</h6>
                            <h5 class="name">Life Coaching Certificate Course </h5>
                            <div class="price-wrapper">
                                <div class="price">
                                    <strong class="new_price"><span>$</span>100.0</strong>
                                    <span class="old_price"><span>$</span>150.00</span>
                                </div>
                                <div class="rating">
                                    <input name="course_rating" class="default_rating rating-loading" value="4">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <div class="text-center text-md-left">
            <a href="#" class="courses-link">(See all courses)</a>
        </div>
    </div>
</section>
<section class="categories-section">
    <div class="container">
        <h2>Explore by Category</h2>
        <div class="categories">
            <div class="category">
                <a href="#">
                    <img src="{{ asset('images/categories/img-1.jpg') }}" alt="image">
                    <h3>Postgraduate</h3>
                </a>
            </div>
            <div class="category">
                <a href="#">
                    <img src="{{ asset('images/categories/img-2.jpg') }}" alt="image">
                    <h3>Hobbies</h3>
                </a>
            </div>
            <div class="category">
                <a href="#">
                    <img src="{{ asset('images/categories/img-3.jpg') }}" alt="image">
                    <h3>Kids Trainings</h3>
                </a>
            </div>
            <div class="category">
                <a href="#">
                    <img src="{{ asset('images/categories/img-4.jpg') }}" alt="image">
                    <h3>Driving Schools</h3>
                </a>
            </div>
            <div class="category">
                <a href="#">
                    <img src="{{ asset('images/categories/img-5.jpg') }}" alt="image">
                    <h3>Professional Training</h3>
                </a>
            </div>
            <div class="category text-center">
                <a href="#" class="btn btn-primary btn-large">Explore All</a>
            </div>
        </div>
    </div>
    <div class="features-wrapper">
        <div class="container">
            <div class="inner">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="feature">
                            <i class="icon">
                                <img src="{{ asset('images/categories/find.png') }}" alt="Icon">
                            </i>
                            <h3>Find & Compare</h3>
                            <p>best schools and courses</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="feature">
                            <i class="icon">
                                <img src="{{ asset('images/categories/reviews.png') }}" alt="Icon">
                            </i>
                            <h3>Reviews</h3>
                            <p>from other students will help you choose </p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="feature">
                            <i class="icon">
                                <img src="{{ asset('images/categories/information.png') }}" alt="Icon">
                            </i>
                            <h3>Request information</h3>
                            <p>all in 1 place</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="feature">
                            <i class="icon">
                                <img src="{{ asset('images/categories/hart.png') }}" alt="Icon">
                            </i>
                            <h3>Save your selection</h3>
                            <p>and manage training alerts and offers</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="feature">
                            <i class="icon">
                                <img src="{{ asset('images/categories/support.png') }}" alt="Icon">
                            </i>
                            <h3>Can’t decide?</h3>
                            <p>just contact us, we will be happy to help you</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="feature text-center">
                            <a href="#" class="btn btn-primary btn-large">Get More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="subjects-section">
    <div class="container">
        <h2>Get inspired by top subject areas</h2>
        <div class="row">
            <div class="col-6 col-md-4 col-xl-3">
                <div class="subject">
                    <a href="#">
                        <img src="{{ asset('images/subjects/img-1.jpg') }}" alt="IT & Computing">
                        <h4>IT & Computing</h4>
                    </a>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="subject">
                    <a href="#">
                        <img src="{{ asset('images/subjects/img-2.jpg') }}" alt="Maths for Matura">
                        <h4>Maths for Matura</h4>
                    </a>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="subject">
                    <a href="#">
                        <img src="{{ asset('images/subjects/img-3.jpg') }}" alt="Photography">
                        <h4>Photography</h4>
                    </a>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="subject">
                    <a href="#">
                        <img src="{{ asset('images/subjects/img-4.jpg') }}" alt="graphic design">
                        <h4>graphic design</h4>
                    </a>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="subject">
                    <a href="#">
                        <img src="{{ asset('images/subjects/img-5.jpg') }}" alt="Interpersonal training">
                        <h4>Interpersonal training</h4>
                    </a>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="subject">
                    <a href="#">
                        <img src="{{ asset('images/subjects/img-6.jpg') }}" alt="English">
                        <h4>English</h4>
                    </a>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="subject">
                    <a href="#">
                        <img src="{{ asset('images/subjects/img-7.jpg') }}" alt="Telecommunications">
                        <h4>Telecommunications</h4>
                    </a>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="subject">
                    <a href="#">
                        <img src="{{ asset('images/subjects/img-8.jpg') }}" alt="Music">
                        <h4>Music</h4>
                    </a>
                </div>
            </div>
        </div>
        <div class="text-center">
            <a href="#" class="btn btn-primary btn-large">Explore All</a>
        </div>
    </div>
</section>
<section class="schools-section">
    <div class="container">
        <h2>Top schools</h2>
        <div class="schools-carousel">
            <div class="item">
                <div class="school-box" data-mh="schools">
                    <div class="image-wrapper">
                        <i class="like-icon"></i>
                        <img src="{{ asset('images/schools/school-1.jpg') }}" alt="image">
                    </div>
                    <div class="content">
                        <h5>Crockerne Church of England</h5>
                        <div class="address">Bexley, London borough</div>
                        <div class="btn-wrapper">
                            <button class="btn btn-outline btn-outline-secondary">Request information</button>
                            <div class="rating">
                                <input name="school_rating" class="default_rating rating-loading" value="4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="school-box" data-mh="schools">
                    <div class="image-wrapper">
                        <i class="like-icon"></i>
                        <img src="{{ asset('images/schools/school-2.jpg') }}" alt="image">
                    </div>
                    <div class="content">
                        <h5>Forest School London</h5>
                        <div class="address">Winchester, England</div>
                        <div class="btn-wrapper">
                            <button class="btn btn-outline btn-outline-secondary">Request information</button>
                            <div class="rating">
                                <input name="school_rating" class="default_rating rating-loading" value="4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="school-box" data-mh="schools">
                    <div class="image-wrapper">
                        <i class="like-icon"></i>
                        <img src="{{ asset('images/schools/school-3.jpg') }}" alt="image">
                    </div>
                    <div class="content">
                        <h5>Waterfall College</h5>
                        <div class="address">Bexley, London borough</div>
                        <div class="btn-wrapper">
                            <button class="btn btn-outline btn-outline-secondary">Request information</button>
                            <div class="rating">
                                <input name="school_rating" class="default_rating rating-loading" value="4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="school-box" data-mh="schools">
                    <div class="image-wrapper">
                        <i class="like-icon"></i>
                        <img src="{{ asset('images/schools/school-4.jpg') }}" alt="image">
                    </div>
                    <div class="content">
                        <h5>St. Mary’s CE High School</h5>
                        <div class="address">Winchester, England</div>
                        <div class="btn-wrapper">
                            <button class="btn btn-outline btn-outline-secondary">Request information</button>
                            <div class="rating">
                                <input name="school_rating" class="default_rating rating-loading" value="4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="school-box" data-mh="schools">
                    <div class="image-wrapper">
                        <i class="like-icon"></i>
                        <img src="{{ asset('images/schools/school-1.jpg') }}" alt="image">
                    </div>
                    <div class="content">
                        <h5>Crockerne Church of England</h5>
                        <div class="address">Bexley, London borough</div>
                        <div class="btn-wrapper">
                            <button class="btn btn-outline btn-outline-secondary">Request information</button>
                            <div class="rating">
                                <input name="school_rating" class="default_rating rating-loading" value="4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="school-box" data-mh="schools">
                    <div class="image-wrapper">
                        <i class="like-icon"></i>
                        <img src="{{ asset('images/schools/school-2.jpg') }}" alt="image">
                    </div>
                    <div class="content">
                        <h5>Forest School London</h5>
                        <div class="address">Winchester, England</div>
                        <div class="btn-wrapper">
                            <button class="btn btn-outline btn-outline-secondary">Request information</button>
                            <div class="rating">
                                <input name="school_rating" class="default_rating rating-loading" value="4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="school-box" data-mh="schools">
                    <div class="image-wrapper">
                        <i class="like-icon"></i>
                        <img src="{{ asset('images/schools/school-3.jpg') }}" alt="image">
                    </div>
                    <div class="content">
                        <h5>Waterfall College</h5>
                        <div class="address">Bexley, London borough</div>
                        <div class="btn-wrapper">
                            <button class="btn btn-outline btn-outline-secondary">Request information</button>
                            <div class="rating">
                                <input name="school_rating" class="default_rating rating-loading" value="4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="school-box" data-mh="schools">
                    <div class="image-wrapper">
                        <i class="like-icon"></i>
                        <img src="{{ asset('images/schools/school-4.jpg') }}" alt="image">
                    </div>
                    <div class="content">
                        <h5>St. Mary’s CE High School</h5>
                        <div class="address">Winchester, England</div>
                        <div class="btn-wrapper">
                            <button class="btn btn-outline btn-outline-secondary">Request information</button>
                            <div class="rating">
                                <input name="school_rating" class="default_rating rating-loading" value="4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center">
            <a href="#" class="btn btn-primary btn-large">Explore more</a>
        </div>
    </div>
</section>
<section class="let-us-know">
    <div class="container text-center">
        <h3>Would you like to list your school in our website?</h3>
        <a href="#" class="btn btn-primary btn-large">Let Us Know</a>
    </div>
</section>
@endsection
