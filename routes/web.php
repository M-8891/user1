<?php

use App\Http\Controllers\admin\ArtistsController;
use App\Http\Controllers\admin\ConsumerController;
use App\Http\Controllers\admin\CountryController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\StudentController;
use App\Http\Controllers\admin\TeacherController;
use App\Http\Controllers\admin\StaticPagesController;
use App\Http\Controllers\HomesController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [HomesController::class, 'index'])->name('home');
Route::get('/abouts', [HomesController::class, 'abouts'])->name('abouts');

Route::get('/contact', [HomesController::class, 'contactus'])->name('contact');
Route::post('/contact', [HomesController::class, 'contactus'])->name('contact-post');

Route::get('login', [LoginController::class, 'login'])->name('auth-login');
Route::post('login', [LoginController::class, 'login'])->name('auth-login-post');

Route::get('signup', [LoginController::class, 'signup'])->name('auth-signup');
Route::post('signup', [LoginController::class, 'signup'])->name('auth-signup-post');
//logout
// routes/web.php
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout-post');

// Route::get('admin/manager', [ManagerController::class, 'index'])->name('manager-view');
// Route::get('admin/manager/add', [ManagerController::class, 'add']);
// Route::get('admin/manager/edit', [ManagerController::class, 'edit']);

Route::middleware(['auth'])->group(function () {

    Route::get('admin/dashbaord', [DashboardController::class, 'index'])->name('admin-dashboard');

    Route::get('admin/students', [StudentController::class, 'index'])->name('students-view');
    Route::get('admin/students/add', [StudentController::class, 'add'])->name('create-student');
    Route::get('admin/students/edit/{id?}', [StudentController::class, 'edit'])->name('update-student');
    Route::post('admin/students/add', [StudentController::class, 'add'])->name('create-student-post');
    Route::post('admin/students/edit/{id?}', [StudentController::class, 'edit'])->name('update-student-post');
    Route::get('admin/students/delete/{id?}', [StudentController::class, 'delete'])->name('delete-student');

    Route::get('admin/country', [CountryController::class, 'index'])->name('countries-view');

    Route::get('admin/country/add', [CountryController::class, 'add'])->name('create-countries');
    Route::post('admin/country/add', [CountryController::class, 'add'])->name('create-countries-post');

    Route::get('admin/teachers', [TeacherController::class, 'index'])->name('teachers-view');

    Route::get('admin/teachers/add', [TeacherController::class, 'add'])->name('create-teachers');
    Route::post('admin/teachers/add', [TeacherController::class, 'add'])->name('create-teachers-post');

    Route::get('admin/teachers/edit/{id?}', [TeacherController::class, 'edit'])->name('teacher-edit');
    Route::post('admin/teachers/edit/{id?}', [TeacherController::class, 'edit'])->name('teacher-update');

    Route::get('admin/teachers/delete/{id?}', [TeacherController::class, 'delete'])->name('delete-teachers');

    Route::get('admin/teachers/teachergalary/{id?}', [TeacherController::class, 'view'])->name('teachergallary-view');
    Route::get('admin/teachers/teachergalarydelet/{id?}', [TeacherController::class, 'deleteGallary'])->name('delete_teacher_image');

    //get downloads pdf
    Route::get('admin/teachers/teacher-pdf', [TeacherController::class, 'downloadPdf'])->name('teacher-pdf');
    //get downloads excel
    Route::get('admin/teachers/teacher-excel', [TeacherController::class, 'downloadExcel'])->name('teacher-excel');

    // ajax based routes
    Route::get('admin/teachers/get-state/{id?}', [TeacherController::class, 'getStates'])->name('get-states');

    Route::get('admin/teachers/get-cities/{id?}', [TeacherController::class, 'getCities'])->name('get-cities');

    Route::get('admin/teachers/search', [TeacherController::class, 'search'])->name('teachers-search');

    //teacher route for add country
    Route::post('admin/teachers/add-country', [TeacherController::class, 'addCountry'])->name('add-ajax-based-country');

    Route::post('admin/teachers/add-state', [TeacherController::class, 'addState'])->name('add-ajax-based-state');

    //static page manager start

    Route::get('admin/static', [StaticPagesController::class, 'index'])->name('static-view');
        Route::get('admin/static/add', [StaticPagesController::class, 'add'])->name('create-static');
    Route::post('admin/static/add', [StaticPagesController::class, 'add'])->name('create-static-post');

    //static page manager start end

    Route::get('admin/artists', [ArtistsController::class, 'index'])->name('artist-view');

    Route::get('admin/artists/add', [ArtistsController::class, 'add'])->name('create-artist');
    Route::post('admin/artists/add', [ArtistsController::class, 'add'])->name('create-artist-post');

    Route::get('admin/artists/edit/{id?}', [ArtistsController::class, 'edit'])->name('artist-edit');
    Route::post('admin/artists/edit/{id?}', [ArtistsController::class, 'edit'])->name('artist-update');
    Route::get('admin/artists/delete/{id?}', [ArtistsController::class, 'delete'])->name('delete-artist');

    Route::get('admin/artists/artistgallary/{id?}', [ArtistsController::class, 'view'])->name('artistgallary-view');
    Route::get('admin/artists/artistgallarydelet/{id?}', [ArtistsController::class, 'deleteGallary'])->name('delete-artist-image');

    Route::get('admin/artists/get-state/{id?}', [ArtistsController::class, 'getStates'])->name('get-states');

    Route::get('admin/artists/get-cities/{id?}', [ArtistsController::class, 'getCities'])->name('get-cities');
    Route::get('admin/artists/search', [ArtistsController::class, 'search'])->name('artist-search');
    Route::get('admin/artists/artist-pdf', [ArtistsController::class, 'downloadPdf'])->name('artist-pdf');

//consumer route:-

    Route::get('admin/consumers', [ConsumerController::class, 'index'])->name('consumers-view');

    Route::get('admin/consumers/add', [ConsumerController::class, 'add'])->name('create-consumers');
    Route::post('admin/consumers/add', [ConsumerController::class, 'add'])->name('create-consumers-post');

    Route::get('admin/consumers/edit/{id?}', [ConsumerController::class, 'edit'])->name('consumers-edit');
    Route::post('admin/consumers/edit/{id?}', [ConsumerController::class, 'edit'])->name('consumers-update');

    Route::get('admin/consumers/get-state/{id?}', [ConsumerController::class, 'getStates'])->name('get-states');

    Route::get('admin/consumers/get-cities/{id?}', [ConsumerController::class, 'getCities'])->name('get-cities');
    Route::get('admin/consumers/delete/{id?}', [ConsumerController::class, 'delete'])->name('delete-consumers');

    Route::get('admin/consumers/consumergallary/{id?}', [ConsumerController::class, 'view'])->name('consumergallary-view');
    Route::get('admin/consumers/consumergallarydelet/{id?}', [ConsumerController::class, 'deleteGallary'])->name('delete-consumer-gallary');

    Route::get('admin/consumers/status/{id?}/{status?}', [ConsumerController::class, 'changestatus'])->name('update-consumers-status');
    Route::get('admin/consumers/search', [ConsumerController::class, 'search'])->name('consumers-search');

});
