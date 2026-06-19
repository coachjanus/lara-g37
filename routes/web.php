<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/profile/edit', function () {
    return view('welcome');
})->name('profile.edit');

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/admin', [DashboardController::class])->name('admin.dashboard');

Route::get('/', [App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');
Route::livewire('/blog', 'pages::blog.post-list')->name('blog');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/about', function () {
    return view('about');
})->name('about');

// RoleController
Route::get('/admin/roles', [App\Http\Controllers\Admin\RoleController::class, 'index'])->name('roles.index');

Route::resources([
    'admin/categories' => App\Http\Controllers\Admin\CategoryController::class,
]);

Route::prefix('admin')->group(function () {
    Route::livewire('/', 'admin::dashboard')->name('admin.dashboard');
    Route::livewire('/posts', 'admin::post.post-table')->name('admin.posts');
    Route::livewire('/users', 'admin::user.user-table')->name('admin.users');
    Route::livewire('/posts/create', 'admin::post.create')->name('admin.posts.create');
    Route::livewire('/posts/{post}/edit', 'admin::post.update')->name('admin.posts.edit');
});
