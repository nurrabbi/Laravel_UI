<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;




Route::get('/', function () {
    return view('welcome');
});

Auth::routes(['verify' => true]);

Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('verified');
Route::get('/profile', [HomeController::class, 'profile'])->name('profile')->middleware('verified');
Route::get('/settings', [HomeController::class, 'settings'])->name('settings')->middleware('verified');
Route::post('/password-update', [HomeController::class, 'updatePassword'])->name('settings.password.update');

Route::post('/post-list', [PostController::class, 'index'])->name('post.index');
Route::delete('/post-delete/{id}', [PostController::class, 'deletePost'])->name('post.delete');
