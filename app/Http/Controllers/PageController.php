<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('welcome');
    }

    public function about(): View
    {
        return view('result', ['heading' => 'Страница о нашем проекте']);
    }

    public function user(string $id): View
    {
        return view('result', ['heading' => 'Страница пользователя №'.$id]);
    }

    public function hello(string $name = 'гость'): View
    {
        return view('hello', ['name' => $name]);
    }

    public function comment(string $post, string $comment): View
    {
        return view('result', ['heading' => "Статья №{$post}, комментарий №{$comment}"]);
    }

    public function post(string $id): View
    {
        return view('result', ['heading' => 'Просмотр статьи №'.$id]);
    }
}
