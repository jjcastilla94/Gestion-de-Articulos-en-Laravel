@extends('layouts.master')

@section('title', 'Artículos del autor')

@section('sidebar')
    @parent
    <p>Sección de artículos</p>
@endsection

@section('content')
    <h1>Artículos del autor</h1>

    <p><strong>ID del autor:</strong> {{ $id }}</p>
    <p><strong>Nombre:</strong> {{ $username }}</p>

    <h2>Listado de artículos</h2>

    @if (count($articles) > 0)
        <ul>
            @foreach ($articles as $article)
                <li>{{ $article }}</li>
            @endforeach
        </ul>
    @else
        <p>No existen artículos</p>
    @endif

@endsection
