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

        Route::group(['prefix' => 'schoolcategory'], function () {
            Route::get('/', 'SchoolCategoryController@index')->name('admin.schoolcategory.index');
            Route::get('/create', 'SchoolCategoryController@create')->name('admin.schoolcategory.create');          
            Route::get('/edit/{id}', 'SchoolCategoryController@edit')->name('admin.schoolcategory.edit');
            Route::get('/delete/{id}', 'SchoolCategoryController@delete')->name('admin.schoolcategory.delete');          
            Route::post('/postcategory', 'SchoolCategoryController@postusers')->name('admin.schoolcategory.addedit');
        });


    });
});

Route::group(['prefix' => 'dashboard', 'namespace' => 'Dashboard'], function () {
     Route::group(['middleware' => ['school_admin']], function () {
        Route::get('/', 'DashboardController@index')->name('dashboard.index');

         Route::group(['prefix' => 'school'], function () {
            Route::get('/', 'SchoolController@index')->name('dashboard.school.index');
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


