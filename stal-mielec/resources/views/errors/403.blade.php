{{-- resources/views/errors/403.blade.php --}}
@extends('layouts.app')
@section('title', '403 — Brak dostępu')

@section('content')
<div class="flex flex-col items-center justify-center py-32 text-center">
    <div class="font-display font-900 text-8xl mb-4" style="color: var(--border);">403</div>
    <h1 class="font-display font-700 text-2xl text-white uppercase mb-3">Brak uprawnień</h1>
    <p class="text-sm max-w-sm" style="color: var(--text-muted);">
        Nie masz uprawnień do tej strony. Jeśli uważasz, że to błąd, skontaktuj się z administratorem.
    </p>
    <a href="{{ route('home') }}"
       class="mt-8 px-6 py-3 rounded-lg font-600 text-white text-sm"
       style="background: var(--stal-blue);">
        Wróć na stronę główną
    </a>
</div>
@endsection
