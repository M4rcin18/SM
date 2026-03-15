{{-- resources/views/matches/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Mecze – Stal Mielec Archive')

@section('content')
<div class="mb-6 animate-in">
    <h1 class="font-display font-900 text-4xl text-white uppercase mb-1">Mecze</h1>
    <p class="text-sm" style="color: var(--text-muted);">Historia wszystkich spotkań Stal Mielec</p>
</div>

{{-- Filters --}}
<form method="GET" class="mb-6 flex flex-wrap gap-3 animate-in delay-1">
    <select name="season_id" class="px-3 py-2 rounded text-sm"
            style="background: var(--surface-2); border: 1px solid var(--border); color: var(--text);"
            onchange="this.form.submit()">
        <option value="">Wszystkie sezony</option>
        @foreach($seasons as $season)
        <option value="{{ $season->id }}" {{ request('season_id') == $season->id ? 'selected' : '' }}>
            {{ $season->competition->name }} {{ $season->season_name }}
        </option>
        @endforeach
    </select>

    <select name="status" class="px-3 py-2 rounded text-sm"
            style="background: var(--surface-2); border: 1px solid var(--border); color: var(--text);"
            onchange="this.form.submit()">
        <option value="">Wszystkie statusy</option>
        <option value="finished" {{ request('status') === 'finished' ? 'selected' : '' }}>Zakończone</option>
        <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Zaplanowane</option>
    </select>

    <div class="flex-1 min-w-48">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Szukaj klubu..."
               class="w-full px-3 py-2 rounded text-sm"
               style="background: var(--surface-2); border: 1px solid var(--border); color: var(--text);">
    </div>
    <button type="submit" class="px-4 py-2 rounded text-sm font-600 text-white" style="background: var(--stal-blue);">
        Filtruj
    </button>
</form>

{{-- Matches table --}}
<div class="animate-in delay-2" style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Data</th>
                <th>Rozgrywki</th>
                <th>Kolejka</th>
                <th class="text-center">Drużyna domowa</th>
                <th class="text-center">Wynik</th>
                <th class="text-center">Drużyna wyjazdowa</th>
                <th>Stadion</th>
            </tr>
        </thead>
        <tbody>
            @forelse($matches as $match)
            <tr>
                <td class="whitespace-nowrap text-sm" style="color: var(--text-muted);">
                    {{ $match->match_datetime?->format('d.m.Y') ?? '–' }}
                </td>
                <td class="text-xs" style="color: var(--text-muted);">
                    {{ $match->season->competition->short_name ?? $match->season->competition->name }}
                </td>
                <td class="text-xs" style="color: var(--text-muted);">
                    {{ $match->round?->label ?? '–' }}
                </td>
                <td class="text-right font-500 text-white">{{ $match->homeClub->name }}</td>
                <td class="text-center">
                    <a href="{{ route('matches.show', $match) }}"
                       class="inline-block hover:opacity-80 transition-opacity">
                        @if($match->is_finished)
                        <span class="score-badge text-sm px-2 py-0.5">{{ $match->home_score }} – {{ $match->away_score }}</span>
                        @else
                        <span class="text-xs px-2 py-0.5 rounded" style="background: var(--surface-3); color: var(--text-muted);">
                            {{ $match->match_datetime?->format('H:i') ?? 'TBC' }}
                        </span>
                        @endif
                    </a>
                </td>
                <td class="font-500 text-white">{{ $match->awayClub->name }}</td>
                <td class="text-xs" style="color: var(--text-muted);">{{ Str::limit($match->stadium ?? '–', 30) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-12" style="color: var(--text-muted);">
                    Brak meczów spełniających kryteria.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $matches->links() }}</div>

@endsection
