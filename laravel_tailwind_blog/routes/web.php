<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUsersController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['prefix'=>'admin', 'middleware'=>'auth'], function(){

    //ROUTE USERS
    Route::resource('users', AdminUsersController::class);
    Route::Post('restore/{user}', [AdminUsersController::class, 'userRestore'])->name('users.restore');


//ROUTE POSTS
    Route::resource('posts',PostController::class);

});



Auth::routes(['verify' => true]);
