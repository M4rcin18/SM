{{-- resources/views/errors/500.blade.php --}}
@extends('layouts.app')
@section('title', '500 — Błąd serwera')

@section('content')
<div class="flex flex-col items-center justify-center py-32 text-center">
    <div class="font-display font-900 text-8xl mb-4" style="color: var(--border);">500</div>
    <h1 class="font-display font-700 text-2xl text-white uppercase mb-3">Błąd serwera</h1>
    <p class="text-sm max-w-sm" style="color: var(--text-muted);">
        Wystąpił nieoczekiwany błąd po stronie serwera. Spróbuj ponownie za chwilę.
    </p>
    <a href="{{ route('home') }}"
       class="mt-8 px-6 py-3 rounded-lg font-600 text-white text-sm"
       style="background: var(--stal-blue);">
        Wróć na stronę główną
    </a>
</div>
@endsection
