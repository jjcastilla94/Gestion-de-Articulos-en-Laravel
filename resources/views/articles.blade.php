@extends('layouts.master')

@section('title', 'Articles')

@section('content')
    <h1>Articles</h1>
    <p>Author ID: {{ $id }}</p>
    <p>Author Username: {{ $username }}</p>
    <ul>
        @foreach ($articles as $article)
            <li>{{ $article }}</li>
        @endforeach
    </ul>
@endsection