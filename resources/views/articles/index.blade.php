@extends('layouts.master')

@section('title', 'Articles')

@section('content')
<div class="container">
    <h1>Artículos</h1>

    @auth
        <div class="text-center mb-30">
            <a href="{{ route('articles.create') }}" class="btn btn-primary">Crear Nuevo Artículo</a>
        </div>
    @endauth

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if(isset($artic) && $artic->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Fecha</th>
                    @auth
                        <th>Acciones</th>
                    @endauth
                </tr>
            </thead>
            <tbody>
                @foreach($artic as $article)
                <tr>
                    <td>
                        <a href="{{ route('articles.show', $article->id) }}">
                            {{ $article->title }}
                        </a>
                    </td>

                 
                    <td>{{ $article->user ? $article->user->username : 'Sin autor' }}</td>

                  
                    <td>{{ $article->date }}</td>

                    @auth
                    <td>
                        <a href="{{ route('articles.edit', $article->id) }}" class="btn-edit">
                            Editar
                        </a>

                        <form action="{{ route('articles.destroy', $article->id) }}"
                              method="POST"
                              class="inline-form"
                              onsubmit="return confirm('¿Seguro que quieres eliminar este artículo?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">
                                Eliminar
                            </button>
                        </form>
                    </td>
                    @endauth
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay artículos disponibles.</p>
    @endif
</div>
@endsection
