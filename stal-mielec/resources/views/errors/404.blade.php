{{-- resources/views/errors/404.blade.php --}}
@extends('layouts.app')
@section('title', '404 — Nie znaleziono')

@section('content')
<div class="flex flex-col items-center justify-center py-32 text-center">
    <div class="font-display font-900 text-8xl mb-4" style="color: var(--border);">404</div>
    <h1 class="font-display font-700 text-2xl text-white uppercase mb-3">Strona nie istnieje</h1>
    <p class="text-sm max-w-sm" style="color: var(--text-muted);">
        Szukana strona nie istnieje lub została przeniesiona. Sprawdź adres URL i spróbuj ponownie.
    </p>
    <div class="flex gap-3 mt-8">
        <a href="{{ route('home') }}"
           class="px-6 py-3 rounded-lg font-600 text-white text-sm"
           style="background: var(--stal-blue);">
            Strona główna
        </a>
        <a href="{{ route('matches.index') }}"
           class="px-6 py-3 rounded-lg font-600 text-sm"
           style="background: var(--surface-2); color: var(--text-muted); border: 1px solid var(--border);">
            Mecze
        </a>
    </div>
</div>
@endsection
