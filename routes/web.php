<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about']);
Route::get('/user/{id}', [PageController::class, 'user'])->whereNumber('id');
Route::get('/hello/{name?}', [PageController::class, 'hello'])->name('hello');
Route::get('/posts/{post}/comments/{comment}', [PageController::class, 'comment'])
    ->whereNumber(['post', 'comment']);
Route::get('/posts/{id}', [PageController::class, 'post'])
    ->whereNumber('id')
    ->name('posts.show');
