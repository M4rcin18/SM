{{-- resources/views/competitions/show.blade.php --}}
@extends('layouts.app')
@section('title', $title)

@section('content')
<nav class="text-xs mb-6 flex items-center gap-2" style="color: var(--text-muted);">
    <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
    <span>›</span>
    <a href="{{ route('competitions.index') }}" class="hover:text-white transition-colors">Rozgrywki</a>
    <span>›</span>
    <span class="text-white">{{ $competition->name }}</span>
</nav>

<div class="mb-8 animate-in">
    <h1 class="font-display font-900 text-5xl text-white uppercase mb-2">{{ $competition->name }}</h1>
    <div class="text-sm" style="color: var(--text-muted);">
        {{ $competition->country }} · {{ ucfirst($competition->type) }}
        @if($competition->level) · Poziom {{ $competition->level }} @endif
    </div>
    @if($competition->description)
    <p class="mt-3 text-sm leading-relaxed max-w-2xl" style="color: var(--text-muted);">{{ $competition->description }}</p>
    @endif
</div>

<h2 class="font-display font-700 text-white uppercase tracking-wider text-sm mb-4 animate-in delay-1">
    Sezony ({{ $competition->seasons->count() }})
</h2>
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 animate-in delay-2">
    @forelse($competition->seasons as $season)
    <a href="{{ route('seasons.show', $season) }}"
       class="group rounded-lg p-4 text-center transition-all hover:border-blue-700"
       style="background: var(--surface-2); border: 1px solid var(--border);">
        <div class="font-display font-900 text-2xl text-white group-hover:text-blue-400 transition-colors">
            {{ $season->season_name }}
        </div>
    </a>
    @empty
    <div class="col-span-full text-center py-8" style="color: var(--text-muted);">Brak sezonów.</div>
    @endforelse
</div>
@endsection
