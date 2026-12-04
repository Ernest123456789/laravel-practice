@extends('layout')

@section('title', 'Главная')

@section('content')
    <section class="hero">
        <div>
            <h1>Привет! Это мой проект на Laravel.</h1>
            <p>Проект создан через Composer. Этот экран выводит шаблон <code>welcome.blade.php</code>.</p>
        </div>
    </section>
    <nav class="examples" aria-label="Примеры маршрутов">
        <a href="{{ url('/about') }}">О проекте <code>/about</code></a>
        <a href="{{ route('hello', ['name' => 'Анна']) }}">Приветствие по имени <code>/hello/Анна</code></a>
        <a href="{{ route('hello') }}">Приветствие гостя <code>/hello</code></a>
        <a href="{{ url('/user/7') }}">Пользователь <code>/user/7</code></a>
        <a href="{{ route('posts.show', ['id' => 5]) }}">Статья <code>/posts/5</code></a>
        <a href="{{ url('/posts/3/comments/12') }}">Комментарий <code>/posts/3/comments/12</code></a>
    </nav>
@endsection
