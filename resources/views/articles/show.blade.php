@extends('layouts.master')

@section('title', $artic->title)

@section('content')
    <h1>{{ $artic->title }}</h1>
    
    <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 30px 0; border-left: 4px solid #10b981;">
        <p style="margin-bottom: 15px; font-size: 16px; line-height: 1.8; color: #555;">
            {{ $artic->body }}
        </p>
    </div>

    <div style="display: flex; gap: 30px; margin: 30px 0; padding: 20px; background: #f8f9fa; border-radius: 8px;">
        <p style="margin: 0;"><strong>Autor:</strong> <span style="color: #10b981;">{{ $artic->user ? $artic->user->username : 'Sin autor' }}</span></p>
        <p style="margin: 0;"><strong>Fecha:</strong> <span style="color: #10b981;">{{ $artic->date }}</span></p>
    </div>

    <div class="text-center mt-30">
        <a href="{{ route('articles.index') }}" class="btn btn-secondary">Volver a la lista de artículos</a>
    </div>
@endsection
