{{-- resources/views/seasons/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Sezony – Stal Mielec Archive')

@section('content')
<div class="mb-6 animate-in">
    <h1 class="font-display font-900 text-4xl text-white uppercase mb-1">Sezony</h1>
    <p class="text-sm" style="color: var(--text-muted);">Historia sezonów i rozgrywek Stal Mielec</p>
</div>

<form method="GET" class="mb-6 flex gap-3 animate-in delay-1">
    <select name="competition_id" class="px-3 py-2 rounded text-sm"
            style="background: var(--surface-2); border: 1px solid var(--border); color: var(--text);"
            onchange="this.form.submit()">
        <option value="">Wszystkie rozgrywki</option>
        @foreach($competitions as $comp)
        <option value="{{ $comp->id }}" {{ request('competition_id') == $comp->id ? 'selected' : '' }}>{{ $comp->name }}</option>
        @endforeach
    </select>
</form>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 animate-in delay-2">
    @forelse($seasons as $season)
    <a href="{{ route('seasons.show', $season) }}"
       class="group rounded-lg p-5 transition-all hover:border-blue-700"
       style="background: var(--surface-2); border: 1px solid var(--border);">
        <div class="text-xs mb-1 font-600 uppercase tracking-wider" style="color: var(--text-muted);">
            {{ $season->competition->name }}
        </div>
        <div class="font-display font-900 text-3xl text-white group-hover:text-blue-400 transition-colors">
            {{ $season->season_name }}
        </div>
        <div class="text-xs mt-2" style="color: var(--text-muted);">
            {{ $season->competition->country }}
        </div>
    </a>
    @empty
    <div class="col-span-full text-center py-12" style="color: var(--text-muted);">Brak sezonów.</div>
    @endforelse
</div>

<div class="mt-6">{{ $seasons->links() }}</div>
@endsection
