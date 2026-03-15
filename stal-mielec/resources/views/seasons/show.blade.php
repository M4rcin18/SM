@extends('layouts.app')

@section('title', $title)

@section('content')

{{-- Breadcrumb --}}
<nav class="text-xs mb-6 flex items-center gap-2" style="color: var(--text-muted);">
    <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
    <span>›</span>
    <a href="{{ route('seasons.index') }}" class="hover:text-white transition-colors">Sezony</a>
    <span>›</span>
    <span class="text-white">{{ $season->season_name }}</span>
</nav>

{{-- Season header --}}
<div class="mb-8 animate-in">
    <div class="flex items-start justify-between gap-4 flex-wrap">
        <div>
            <div class="text-xs font-600 uppercase tracking-widest mb-1" style="color: var(--gold);">
                {{ $season->competition->name }}
            </div>
            <h1 class="font-display font-900 text-5xl text-white uppercase">
                Sezon {{ $season->season_name }}
            </h1>
        </div>
        <a href="{{ route('competitions.show', $season->competition) }}"
           class="text-xs px-3 py-1.5 rounded transition-colors hover:text-white"
           style="background: var(--surface-3); color: var(--text-muted); border: 1px solid var(--border);">
            → {{ $season->competition->name }}
        </a>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- League table (2/3 width) --}}
    @if($leagueTable->count() > 0)
    <div class="xl:col-span-2 animate-in delay-1" style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
        <div class="px-5 py-4 border-b" style="border-color: var(--border);">
            <h2 class="font-display font-700 text-white uppercase tracking-wider text-sm">Tabela ligowa</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="w-8 text-center">#</th>
                        <th>Klub</th>
                        <th class="text-center">M</th>
                        <th class="text-center">W</th>
                        <th class="text-center">D</th>
                        <th class="text-center">P</th>
                        <th class="text-center">Br+</th>
                        <th class="text-center">Br-</th>
                        <th class="text-center">Rd</th>
                        <th class="text-center font-900" style="color: white;">Pkt</th>
                        <th class="hidden sm:table-cell">Forma</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leagueTable as $entry)
                    @php
                        $club = is_object($entry) ? ($entry->club ?? null) : null;
                        $isMain = $club && $club->is_main_club;
                    @endphp
                    <tr class="{{ $isMain ? 'highlight' : '' }}">
                        <td class="text-center font-display font-700" style="color: var(--text-muted);">
                            {{ is_object($entry) ? $entry->position : ($entry['position'] ?? '-') }}
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                @if($club)
                                <div class="w-4 h-4 rounded-full flex-shrink-0"
                                     style="background: {{ $club->primary_color ?? 'var(--stal-blue)' }};"></div>
                                @endif
                                <span class="font-500 {{ $isMain ? 'text-white font-600' : '' }}">
                                    {{ $club?->name ?? (is_object($entry) ? ($entry->club_name ?? 'Unknown') : 'Unknown') }}
                                </span>
                                @if($isMain)
                                <span class="text-xs px-1 rounded" style="background: rgba(201,168,76,0.2); color: var(--gold);">STL</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center" style="color: var(--text-muted);">
                            {{ is_object($entry) ? $entry->played : ($entry['played'] ?? 0) }}
                        </td>
                        <td class="text-center" style="color: #4ade80;">
                            {{ is_object($entry) ? $entry->won : ($entry['won'] ?? 0) }}
                        </td>
                        <td class="text-center" style="color: #fbbf24;">
                            {{ is_object($entry) ? $entry->drawn : ($entry['drawn'] ?? 0) }}
                        </td>
                        <td class="text-center" style="color: #f87171;">
                            {{ is_object($entry) ? $entry->lost : ($entry['lost'] ?? 0) }}
                        </td>
                        <td class="text-center" style="color: var(--text-muted);">
                            {{ is_object($entry) ? $entry->goals_for : ($entry['goals_for'] ?? 0) }}
                        </td>
                        <td class="text-center" style="color: var(--text-muted);">
                            {{ is_object($entry) ? $entry->goals_against : ($entry['goals_against'] ?? 0) }}
                        </td>
                        <td class="text-center" style="color: var(--text-muted);">
                            @php $gd = is_object($entry) ? $entry->goal_difference : ($entry['goal_difference'] ?? 0); @endphp
                            <span style="color: {{ $gd > 0 ? '#4ade80' : ($gd < 0 ? '#f87171' : 'var(--text-muted)') }}">
                                {{ $gd > 0 ? '+' : '' }}{{ $gd }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="font-display font-900 text-white text-base">
                                {{ is_object($entry) ? $entry->points : ($entry['points'] ?? 0) }}
                            </span>
                        </td>
                        <td class="hidden sm:table-cell">
                            <div class="flex gap-0.5">
                                @php
                                    $form = is_object($entry) ? ($entry->form ?? '') : ($entry['form'] ?? '');
                                @endphp
                                @foreach(str_split($form) as $result)
                                <div class="w-4 h-4 rounded-sm text-xs flex items-center justify-center font-700 font-display
                                            form-{{ strtolower($result) }}"
                                     title="{{ $result === 'W' ? 'Wygrana' : ($result === 'D' ? 'Remis' : 'Porażka') }}">
                                </div>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($leagueTable->count() > 0)
        <div class="px-5 py-3 text-xs border-t flex gap-4" style="border-color: var(--border); color: var(--text-muted);">
            <span>M = Mecze</span>
            <span>W = Wygrane</span>
            <span>D = Remisy</span>
            <span>P = Porażki</span>
            <span>Rd = Różnica bramek</span>
            <span>Pkt = Punkty</span>
        </div>
        @endif
    </div>
    @endif

    {{-- Rounds list (1/3 width) --}}
    <div class="space-y-4 animate-in delay-2">
        <h2 class="font-display font-700 text-white uppercase tracking-wider text-sm">Kolejki i mecze</h2>

        @foreach($season->rounds->take(10) as $round)
        <div style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-4 py-3 border-b flex items-center justify-between" style="border-color: var(--border); background: var(--surface-3);">
                <span class="font-display font-700 text-white text-sm uppercase tracking-wider">
                    {{ $round->label }}
                </span>
                @if($round->round_date)
                <span class="text-xs" style="color: var(--text-muted);">{{ $round->round_date->format('d.m.Y') }}</span>
                @endif
            </div>
            <div class="divide-y" style="border-color: var(--border);">
                @foreach($round->matches as $match)
                <a href="{{ route('matches.show', $match) }}"
                   class="flex items-center gap-2 px-4 py-2.5 hover:bg-opacity-50 transition-colors group"
                   style="hover:background: var(--surface-3);">
                    <div class="flex-1 text-right">
                        <span class="text-xs font-500 text-white group-hover:underline truncate">
                            {{ $match->homeClub->short_name ?? $match->homeClub->name }}
                        </span>
                    </div>
                    <div class="flex-shrink-0 text-center w-16">
                        @if($match->is_finished)
                        <span class="font-display font-700 text-white text-sm">
                            {{ $match->home_score }}–{{ $match->away_score }}
                        </span>
                        @else
                        <span class="font-display text-xs" style="color: var(--text-muted);">
                            {{ $match->match_datetime?->format('H:i') ?? 'TBC' }}
                        </span>
                        @endif
                    </div>
                    <div class="flex-1">
                        <span class="text-xs font-500 text-white truncate">
                            {{ $match->awayClub->short_name ?? $match->awayClub->name }}
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endforeach

        {{-- Standalone matches (no round) --}}
        @if($standaloneMatches->count() > 0)
        <div style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-4 py-3 border-b" style="border-color: var(--border); background: var(--surface-3);">
                <span class="font-display font-700 text-white text-sm uppercase tracking-wider">Inne mecze</span>
            </div>
            <div class="divide-y" style="border-color: var(--border);">
                @foreach($standaloneMatches as $match)
                <a href="{{ route('matches.show', $match) }}"
                   class="flex items-center gap-2 px-4 py-2.5 transition-colors group">
                    <div class="flex-1 text-right text-xs font-500 text-white">
                        {{ $match->homeClub->short_name ?? $match->homeClub->name }}
                    </div>
                    <div class="flex-shrink-0 w-16 text-center">
                        @if($match->is_finished)
                        <span class="font-display font-700 text-white text-sm">{{ $match->score }}</span>
                        @else
                        <span class="text-xs" style="color: var(--text-muted);">vs</span>
                        @endif
                    </div>
                    <div class="flex-1 text-xs font-500 text-white">
                        {{ $match->awayClub->short_name ?? $match->awayClub->name }}
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
