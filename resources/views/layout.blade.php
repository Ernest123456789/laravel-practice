<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Практика Laravel</title>
    <link rel="stylesheet" href="{{ asset('practice.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ url('/') }}">Практика Laravel</a>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>
