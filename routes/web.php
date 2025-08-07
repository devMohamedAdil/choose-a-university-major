<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\TodosController;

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
Auth::routes();

Route::get('/', 'App\Http\Controllers\MainController@index');
Route::get('get-data', 'App\Http\Controllers\MainController@getData');
Route::get('show-job/{id}/{name}', 'App\Http\Controllers\JobFieldController@show');

Route::group(['middleware' => 'auth'], function () {
    // Dashboard
    Route::get('/dashboard', 'App\Http\Controllers\DashboardController@index');

    /* university */
    Route::get('create-university', 'App\Http\Controllers\UniverController@create');
    Route::post('post-university-form', 'App\Http\Controllers\UniverController@store');
    Route::get('all-university', 'App\Http\Controllers\UniverController@index');
    Route::get('edit-university/{id}', 'App\Http\Controllers\UniverController@edit');
    Route::post('update-university/{id}', 'App\Http\Controllers\UniverController@update');
    Route::get('delete-university/{id}', 'App\Http\Controllers\UniverController@destroy');


    /* college */
    Route::get('create-college', 'App\Http\Controllers\CollegeController@create');
    Route::post('post-college-form', 'App\Http\Controllers\CollegeController@store');
    Route::get('all-college', 'App\Http\Controllers\CollegeController@index');
    Route::get('edit-college/{id}', 'App\Http\Controllers\CollegeController@edit');
    Route::post('update-college/{id}', 'App\Http\Controllers\CollegeController@update');
    Route::get('delete-college/{id}', 'App\Http\Controllers\CollegeController@destroy');

    /* department */
    Route::get('create-department', 'App\Http\Controllers\DepartmentController@create');
    Route::post('post-department-form', 'App\Http\Controllers\DepartmentController@store');
    Route::get('all-department', 'App\Http\Controllers\DepartmentController@index');
    Route::get('edit-department/{id}', 'App\Http\Controllers\DepartmentController@edit');
    Route::post('update-department/{id}', 'App\Http\Controllers\DepartmentController@update');
    Route::get('delete-department/{id}', 'App\Http\Controllers\DepartmentController@destroy');

    /* qualified */
    Route::get('create-qualified', 'App\Http\Controllers\QualifiedController@create');
    Route::post('post-qualified-form', 'App\Http\Controllers\QualifiedController@store');
    Route::get('all-qualified', 'App\Http\Controllers\QualifiedController@index');
    Route::get('edit-qualified/{id}', 'App\Http\Controllers\QualifiedController@edit');
    Route::post('update-qualified/{id}', 'App\Http\Controllers\QualifiedController@update');
    Route::get('delete-qualified/{id}', 'App\Http\Controllers\QualifiedController@destroy');

    /* studyField */
    Route::get('create-studyfield', 'App\Http\Controllers\FieldOfStudyController@create');
    Route::post('post-studyfield-form', 'App\Http\Controllers\FieldOfStudyController@store');
    Route::get('all-studyfield', 'App\Http\Controllers\FieldOfStudyController@index');
    Route::get('edit-studyfield/{id}', 'App\Http\Controllers\FieldOfStudyController@edit');
    Route::post('update-studyfield/{id}', 'App\Http\Controllers\FieldOfStudyController@update');
    Route::get('delete-studyfield/{id}', 'App\Http\Controllers\FieldOfStudyController@destroy');

    /* jobField */
    Route::get('create-jobfield', 'App\Http\Controllers\JobFieldController@create');
    Route::post('post-jobfield-form', 'App\Http\Controllers\JobFieldController@store');
    Route::get('all-jobfield', 'App\Http\Controllers\JobFieldController@index');
    Route::get('edit-jobfield/{id}', 'App\Http\Controllers\JobFieldController@edit');
    Route::post('update-jobfield/{id}', 'App\Http\Controllers\JobFieldController@update');
    Route::get('delete-jobfield/{id}', 'App\Http\Controllers\JobFieldController@destroy');
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
