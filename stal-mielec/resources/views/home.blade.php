{{-- HOME PAGE: resources/views/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Stal Mielec Archive – Historia Klubu')
@section('meta_description', 'Oficjalne archiwum historyczne Stal Mielec. Mecze, zawodnicy, sezony i statystyki od 1939 roku.')

@section('content')

{{-- Hero --}}
<div class="relative mb-16 animate-in overflow-hidden rounded-xl" style="background: var(--surface-2); border: 1px solid var(--border);">
    <div class="absolute inset-0 opacity-5"
         style="background: radial-gradient(ellipse at 20% 50%, var(--stal-blue), transparent 60%), radial-gradient(ellipse at 80% 50%, var(--gold), transparent 60%);"></div>
    <div class="relative px-8 py-16 text-center">
        <div class="inline-block mb-4 text-xs font-700 uppercase tracking-widest px-3 py-1 rounded"
             style="background: rgba(201,168,76,0.15); color: var(--gold); border: 1px solid rgba(201,168,76,0.3);">
            Założony w 1939 roku · Mielec, Polska
        </div>
        <h1 class="font-display font-900 text-5xl md:text-8xl text-white uppercase leading-none mb-4">
            STAL<br>
            <span style="color: var(--stal-blue);">MIELEC</span>
        </h1>
        <p class="text-lg max-w-xl mx-auto" style="color: var(--text-muted);">
            Historyczne archiwum polskiego klubu piłkarskiego. Pełna baza meczów, zawodników i statystyk.
        </p>
        <div class="flex justify-center gap-4 mt-8 flex-wrap">
            <a href="{{ route('matches.index') }}"
               class="px-6 py-3 rounded-lg font-600 text-white transition-all hover:opacity-90"
               style="background: var(--stal-blue);">
                Przeglądaj mecze
            </a>
            <a href="{{ route('seasons.index') }}"
               class="px-6 py-3 rounded-lg font-600 transition-all hover:text-white"
               style="background: var(--surface-3); color: var(--text-muted); border: 1px solid var(--border);">
                Historia sezonów
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    {{-- Recent matches --}}
    <div class="lg:col-span-2 animate-in delay-1">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display font-700 text-white uppercase tracking-wider">Ostatnie mecze</h2>
            <a href="{{ route('matches.index') }}" class="text-xs hover:text-white transition-colors" style="color: var(--text-muted);">
                Wszystkie →
            </a>
        </div>
        <div class="space-y-2">
            @forelse($recentMatches as $match)
            <a href="{{ route('matches.show', $match) }}"
               class="flex items-center gap-4 px-4 py-3 rounded-lg group transition-all hover:border-blue-900"
               style="background: var(--surface-2); border: 1px solid var(--border);">
                <div class="flex-shrink-0 text-xs" style="color: var(--text-muted);">
                    {{ $match->match_datetime?->format('d.m') ?? '–' }}
                </div>
                <div class="flex-1 text-sm font-500 text-white text-right truncate">{{ $match->homeClub->name }}</div>
                <div class="flex-shrink-0 text-center">
                    <span class="score-badge text-sm px-3 py-1">
                        {{ $match->home_score }} – {{ $match->away_score }}
                    </span>
                </div>
                <div class="flex-1 text-sm font-500 text-white truncate">{{ $match->awayClub->name }}</div>
                <div class="flex-shrink-0 text-xs" style="color: var(--text-muted);">
                    {{ $match->season->competition->short_name ?? $match->season->competition->name }}
                </div>
            </a>
            @empty
            <div class="text-sm py-8 text-center" style="color: var(--text-muted);">Brak danych o meczach.</div>
            @endforelse
        </div>

        {{-- Upcoming --}}
        @if($upcomingMatches->count() > 0)
        <div class="mt-8">
            <h2 class="font-display font-700 text-white uppercase tracking-wider mb-4">Nadchodzące mecze</h2>
            <div class="space-y-2">
                @foreach($upcomingMatches as $match)
                <a href="{{ route('matches.show', $match) }}"
                   class="flex items-center gap-4 px-4 py-3 rounded-lg transition-all"
                   style="background: var(--surface-2); border: 1px solid var(--border);">
                    <div class="flex-shrink-0 text-xs" style="color: var(--text-muted);">
                        {{ $match->match_datetime?->format('d.m H:i') ?? 'TBC' }}
                    </div>
                    <div class="flex-1 text-sm font-500 text-white text-right truncate">{{ $match->homeClub->name }}</div>
                    <div class="flex-shrink-0 px-3 py-1 rounded text-xs font-display font-700" style="background: var(--surface-3); color: var(--text-muted);">vs</div>
                    <div class="flex-1 text-sm font-500 text-white truncate">{{ $match->awayClub->name }}</div>
                    <div class="flex-shrink-0 text-xs" style="color: var(--text-muted);">
                        {{ $match->season->competition->short_name ?? '' }}
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Sidebar --}}
    <div class="space-y-6 animate-in delay-2">

        {{-- Top scorers --}}
        @if($topScorers->count() > 0)
        <div style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h3 class="font-display font-700 text-white uppercase tracking-wider text-sm">Najlepsi strzelcy</h3>
            </div>
            <div class="divide-y" style="border-color: var(--border);">
                @foreach($topScorers as $index => $scorer)
                <a href="{{ route('players.show', $scorer->slug) }}"
                   class="flex items-center gap-3 px-5 py-3 hover:bg-opacity-50 transition-colors group">
                    <span class="font-display font-900 text-2xl w-6 text-center flex-shrink-0"
                          style="color: {{ $index === 0 ? 'var(--gold)' : 'var(--border)' }}">{{ $index + 1 }}</span>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-500 text-white group-hover:underline truncate">{{ $scorer->full_name }}</div>
                        <div class="text-xs" style="color: var(--text-muted);">{{ \App\Models\Player::POSITIONS[$scorer->position] ?? $scorer->position }}</div>
                    </div>
                    <span class="font-display font-900 text-xl" style="color: #4ade80;">{{ $scorer->goals }}</span>
                </a>
                @endforeach
            </div>
            <div class="px-5 py-3 border-t" style="border-color: var(--border);">
                <a href="{{ route('players.index') }}" class="text-xs hover:text-white transition-colors" style="color: var(--text-muted);">
                    Wszyscy zawodnicy →
                </a>
            </div>
        </div>
        @endif

        {{-- Club facts --}}
        <div style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h3 class="font-display font-700 text-white uppercase tracking-wider text-sm">O klubie</h3>
            </div>
            <div class="px-5 py-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <span style="color: var(--text-muted);">Założony</span>
                    <span class="text-white font-600">1939</span>
                </div>
                <div class="flex justify-between">
                    <span style="color: var(--text-muted);">Miasto</span>
                    <span class="text-white font-600">Mielec</span>
                </div>
                <div class="flex justify-between">
                    <span style="color: var(--text-muted);">Stadion</span>
                    <span class="text-white font-600">Stadion Miejski</span>
                </div>
                <div class="flex justify-between">
                    <span style="color: var(--text-muted);">Barwy</span>
                    <div class="flex gap-1">
                        <div class="w-4 h-4 rounded-sm" style="background: #003DA5;"></div>
                        <div class="w-4 h-4 rounded-sm" style="background: #FFFFFF; border: 1px solid var(--border);"></div>
                    </div>
                </div>
                <div class="flex justify-between">
                    <span style="color: var(--text-muted);">Tytuły mistrzowskie</span>
                    <span class="font-600" style="color: var(--gold);">2×</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
