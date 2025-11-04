<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Profile\EditController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Profile\ShowController;
use App\Http\Controllers\Profile\UpdateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/forum', function () {
    return ('forum');
});


//посты
Route::group(['namespace' => 'App\Http\Controllers\Post'], function () {
    Route::get('/posts', 'IndexController')->name('posts.index');
    Route::get('/posts/create', 'CreateController')->name('posts.create');
    Route::post('/posts', 'StoreController')->name('posts.store');
    Route::get('/posts/{post}', 'ShowController')->name('posts.show');
    Route::get('/posts/{post}/edit', 'EditController')->name('posts.edit');
    Route::patch('/posts/{post}', 'UpdateController')->name('posts.update');
    Route::delete('/posts/{post}', 'DestroyController')->name('posts.delete');
});
//
Route::group(['namespace' => 'App\Http\Controllers\Profile'], function () {
    Route::get('/profile', ProfileController::class)->name('profile.index');
    Route::get('/profile/edit', EditController::class)->name('profile.edit');
    Route::patch('/profile', UpdateController::class)->name('profile.update');
});


Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/main', [\App\Http\Controllers\MainController::class, 'index'])->name('main.index');
Route::get('/contacts', [\App\Http\Controllers\ContactController::class, 'index'])->name('contacts.index');
//Route::get('/profile', [\App\Http\Controllers\Profile\ProfileController::class, 'index'])->name('profile.index');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
