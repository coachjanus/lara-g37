<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/hello', function () {
//     return "<h1>Hello world</h1>";
// });


// Route::get('/hello', function () {
//     return view('hello');
// });


// Route::get('/hello', function () {
//     return view('hello', ['title'=>"Welcome page"]);
// });

// Route::get('/', [HomeController::class, 'index']);
// Route::get('/admin', 'App\Http\Controllers\Admin\DashboardController');
Route::get('/admin', [DashboardController::class]);

Route::get('/', [App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

Route::get('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::get('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register');