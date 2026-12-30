<?php

use App\Http\Controllers\Admin\AuthController;
use Illuminate\Support\Facades\Route;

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
    Route::view('/categories', 'backend.categories')->name('categories.index');
    Route::view('/comments', 'backend.comments')->name('comments.index');
    Route::view('/users', 'backend.users')->name('users.index');
    Route::view('/roles', 'backend.roles')->name('roles.index');
    Route::view('/settings', 'backend.settings')->name('settings');
    Route::view('/ui-elements', 'backend.ui-elements')->name('ui-elements');
});
