<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', 'HomeController@index')->name('home');

Auth::routes(['verify' => true]);
Route::get('auth/{provider}', 'Auth\LoginController@redirectToProvider');
Route::get('auth/{provider}/callback', 'Auth\LoginController@handleProviderCallback');


Route::get('/test', 'HomeController@test')->name('test');
Route::get('/schoolregister', 'HomeController@schoolRegister')->name('schoolregister');
Route::get('/studentregister', 'HomeController@studentRegister')->name('studentregister');
Route::get('/courseprofile', 'HomeController@CourseProfile')->name('courseprofile');
Route::get('/schools', 'HomeController@schools')->name('schools');
Route::get('/schoolslist', 'HomeController@schoolslist')->name('schoolslist');
Route::get('/courseslist', 'HomeController@courseslist')->name('courseslist');
Route::get('/contactus', 'HomeController@contactus')->name('contactus');
Route::get('/schoolprofile', 'HomeController@schoolprofile')->name('schoolprofile');

Route::get('/registerschhol', 'Auth\RegisterController@registerschhol')->name('registerschool');
Route::group(['prefix' => 'admin', 'namespace' => 'Admin'], function () {

    Route::get('/login', 'AdminController@login')->name('admin.login');
    Route::post('/postlogin', 'AdminController@loginpost')->name('admin.postlogin');

    Route::group(['middleware' => ['admin']], function () {
        Route::get('/', 'AdminController@index')->name('admin.index');
        Route::post('/logout', 'AdminController@logout')->name('admin.logout');

        Route::group(['prefix' => 'users'], function () {
            Route::get('/', 'UsersController@index')->name('admin.users.index');
            Route::get('/create', 'UsersController@create')->name('admin.users.create');          
            Route::get('/edit/{id}', 'UsersController@edit')->name('admin.users.edit');
            Route::get('/delete/{id}', 'UsersController@delete')->name('admin.users.delete');          
            Route::post('/postusers', 'UsersController@postusers')->name('admin.users.addedit');
        });

        Route::group(['prefix' => 'schools'], function () {
            Route::get('/', 'SchoolsController@index')->name('admin.schools.index');
            Route::get('/create', 'SchoolsController@create')->name('admin.School.create');
            Route::get('/edit/{id}', 'SchoolsController@edit')->name('admin.school.edit');
            Route::get('/delete/{id}', 'SchoolsController@delete')->name('admin.school.delete');
            Route::post('/createschool', 'SchoolsController@postschool')->name('admin.school.addedit');
            Route::get('/approve/{id}', 'SchoolsController@approve')->name('admin.schools.approve');
            Route::get('/unapprove/{id}', 'SchoolsController@unapprove')->name('admin.schools.unapprove');
        });

        Route::group(['prefix' => 'schoolcategory'], function () {
            Route::get('/', 'SchoolCategoryController@index')->name('admin.schoolcategory.index');
            Route::get('/create', 'SchoolCategoryController@create')->name('admin.schoolcategory.create');          
            Route::get('/edit/{id}', 'SchoolCategoryController@edit')->name('admin.schoolcategory.edit');
            Route::get('/delete/{id}', 'SchoolCategoryController@delete')->name('admin.schoolcategory.delete');          
            Route::post('/postcategory', 'SchoolCategoryController@postusers')->name('admin.schoolcategory.addedit');
        });



        Route::group(['prefix' => 'amenities'], function () {
            Route::get('/', 'AmenitiesController@index')->name('admin.amenities.index');
            Route::get('/create', 'AmenitiesController@create')->name('admin.amenities.create');          
            Route::get('/edit/{id}', 'AmenitiesController@edit')->name('admin.amenities.edit');
            Route::get('/delete/{id}', 'AmenitiesController@delete')->name('admin.amenities.delete');          
            Route::post('/postamenity', 'AmenitiesController@postamenity')->name('admin.amenities.addedit');
        });

         Route::group(['prefix' => 'extras'], function () {
            Route::get('/', 'ExtrasController@index')->name('admin.extras.index');
            Route::get('/create', 'ExtrasController@create')->name('admin.extras.create');          
            Route::get('/edit/{id}', 'ExtrasController@edit')->name('admin.extras.edit');
            Route::get('/delete/{id}', 'ExtrasController@delete')->name('admin.extras.delete');          
            Route::post('/postextras', 'ExtrasController@postextras')->name('admin.extras.addedit');
        });


    });
});

Route::group(['prefix' => 'dashboard', 'namespace' => 'Dashboard'], function () {
     Route::group(['middleware' => ['school_admin']], function () {
        Route::get('/', 'DashboardController@index')->name('dashboard.index');

         Route::group(['prefix' => 'school'], function () {         
            Route::get('/', 'SchoolController@index')->name('dashboard.school.index');
            Route::get('/create', 'SchoolController@create')->name('dashboard.school.create');          
            Route::get('/edit/{id}', 'SchoolController@edit')->name('dashboard.school.edit');
            Route::get('/delete/{id}', 'SchoolController@delete')->name('dashboard.school.delete');          
            Route::post('/postschool', 'SchoolController@postschool')->name('dashboard.school.addedit');
         });    

          Route::group(['prefix' => 'stats'], function () {
            Route::get('/', 'StatsController@index')->name('dashboard.stats.index');
         });   

         Route::group(['prefix' => 'courses'], function () {
            Route::get('/', 'CoursesController@index')->name('dashboard.courses.index');
         }); 

         Route::group(['prefix' => 'payment'], function () {
            Route::get('/', 'PaymentController@index')->name('dashboard.payment.index');
         }); 


    });
});


