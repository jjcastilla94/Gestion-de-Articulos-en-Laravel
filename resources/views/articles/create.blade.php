@extends('layouts.master')

@section('title', isset($article) ? 'Editar Artículo' : 'Nuevo Artículo')

@section('content')
    <h1>{{ isset($article) ? 'Editar Artículo' : 'Crear Nuevo Artículo' }}</h1>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="list-style: none; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(isset($article))
    <form method="POST" action="{{ route('articles.update', $article->id) }}">
        @method('PUT')
    @else
    <form method="POST" action="{{ route('articles.store') }}">
    @endif

    @csrf

    <div class="form-group">
        <label for="title">Título</label>
        <input type="text" name="title" id="title" value="{{ old('title', $article->title ?? '') }}" required>
    </div>

    <div class="form-group">
        <label for="body">Contenido</label>
        <textarea name="body" id="body" required>{{ old('body', $article->body ?? '') }}</textarea>
    </div>

    <div class="form-group">
        <label for="date">Fecha</label>
        <input type="date" name="date" id="date" value="{{ old('date', $article->date ?? '') }}" required>
    </div>

    <div class="text-center mt-30">
        <button type="submit" class="btn btn-primary">
            {{ isset($article) ? 'Actualizar Artículo' : 'Crear Artículo' }}
        </button>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary mt-20" style="margin-left: 10px;">
            Cancelar
        </a>
    </div>

    </form>
@endsection
