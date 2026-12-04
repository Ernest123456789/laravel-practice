@extends('layout')

@section('title', $heading)

@section('content')
    <section class="result">
        <code class="address">{{ '/'.request()->decodedPath() }}</code>
        <h1>{{ $heading }}</h1>
        <a class="back" href="{{ route('home') }}">На главную</a>
    </section>
@endsection
