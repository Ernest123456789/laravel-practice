<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('result', ['heading' => 'Страница о нашем проекте']);
});

Route::get('/user/{id}', function (string $id) {
    return view('result', ['heading' => 'Страница пользователя №'.$id]);
})->whereNumber('id');

Route::get('/hello/{name?}', function (string $name = 'гость') {
    return view('hello', ['name' => $name]);
})->name('hello');

Route::get('/posts/{post}/comments/{comment}', function (string $post, string $comment) {
    return view('result', ['heading' => "Статья №{$post}, комментарий №{$comment}"]);
})->whereNumber(['post', 'comment']);

Route::get('/posts/{id}', function (string $id) {
    return view('result', ['heading' => 'Просмотр статьи №'.$id]);
})->whereNumber('id')->name('posts.show');
