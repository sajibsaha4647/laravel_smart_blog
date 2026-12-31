<?php

use App\Http\Controllers\Admin\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
/*
|--------------------------------------------------------------------------
| Frontend Routes (Website)
|--------------------------------------------------------------------------
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::view('/', 'frontend.index')->name('home');
Route::view('/blog', 'frontend.blog')->name('blog.index');
Route::view('/blog/post', 'frontend.post')->name('blog.show');
Route::view('/about', 'frontend.about')->name('about');
Route::view('/contact', 'frontend.contact')->name('contact');



/*
|--------------------------------------------------------------------------
| Backend Routes (Admin Panel)
|--------------------------------------------------------------------------
*/


Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('admin.login.store');
});

// Route::view('/admin/login', 'backend.login')->name('admin.login');
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:Super Admin|Editor|Author'])->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

Route::view('/', 'backend.index')->name('dashboard');
    Route::view('/posts', 'backend.posts')->name('posts.index');
    Route::view('/posts/create', 'backend.post-create')->name('posts.create');

    Route::resource('categories', CategoryController::class)
    ->except('show')
    ->middleware('permission:manage categories');

    Route::view('/comments', 'backend.comments')->name('comments.index');
    Route::view('/comments/edit', 'backend.comment-form')->name('comments.edit');
    Route::view('/users', 'backend.users')->name('users.index');
    Route::view('/users/create', 'backend.user-form')->name('users.create');
    Route::view('/roles', 'backend.roles')->name('roles.index');
    Route::view('/roles/create', 'backend.role-form')->name('roles.create');
    Route::view('/settings', 'backend.settings')->name('settings');
    Route::view('/ui-elements', 'backend.ui-elements')->name('ui-elements');
});
