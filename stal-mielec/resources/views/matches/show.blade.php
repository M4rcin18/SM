@extends('layouts.app')

@section('title', $title)
@section('meta_description', "Mecz: {$match->homeClub->name} vs {$match->awayClub->name} – {$match->season->competition->name} {$match->season->season_name}")

@section('content')

{{-- Breadcrumb --}}
<nav class="text-xs mb-6 flex items-center gap-2" style="color: var(--text-muted);">
    <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
    <span>›</span>
    <a href="{{ route('matches.index') }}" class="hover:text-white transition-colors">Mecze</a>
    <span>›</span>
    <span class="text-white">{{ $match->homeClub->short_name ?? $match->homeClub->name }} vs {{ $match->awayClub->short_name ?? $match->awayClub->name }}</span>
</nav>

{{-- Match Header --}}
<div class="rounded-lg overflow-hidden mb-6 animate-in" style="background: var(--surface-2); border: 1px solid var(--border);">

    {{-- Competition bar --}}
    <div class="px-6 py-3 flex items-center justify-between text-xs border-b" style="border-color: var(--border); background: var(--surface-3);">
        <div class="flex items-center gap-3">
            <span class="font-display font-700 uppercase tracking-wider text-white">
                {{ $match->season->competition->name }}
            </span>
            @if($match->round)
            <span style="color: var(--text-muted);">·</span>
            <span style="color: var(--text-muted);">{{ $match->round->label }}</span>
            @endif
        </div>
        <div style="color: var(--text-muted);">
            {{ $match->season->season_name }}
        </div>
    </div>

    {{-- Score section --}}
    <div class="px-6 py-10">
        <div class="flex items-center justify-between gap-4">

            {{-- Home Club --}}
            <div class="flex-1 text-center md:text-right">
                <div class="font-display font-800 text-2xl md:text-4xl text-white leading-tight">
                    {{ $match->homeClub->name }}
                </div>
                <div class="text-xs mt-1" style="color: var(--text-muted);">HOME</div>
            </div>

            {{-- Score --}}
            <div class="flex-shrink-0 text-center">
                @if($match->is_finished)
                    <div class="score-badge inline-flex items-center gap-3 text-4xl md:text-6xl px-6 py-3">
                        <span>{{ $match->home_score }}</span>
                        <span style="opacity:0.4; font-size:0.6em;">:</span>
                        <span>{{ $match->away_score }}</span>
                    </div>
                    @if($match->home_score_ht !== null)
                    <div class="mt-2 text-xs" style="color: var(--text-muted);">
                        ({{ $match->home_score_ht }} : {{ $match->away_score_ht }} HT)
                    </div>
                    @endif
                @else
                    <div class="score-badge inline-flex items-center gap-3 text-3xl px-6 py-3">
                        vs
                    </div>
                    @if($match->match_datetime)
                    <div class="mt-2 text-sm font-600 text-white">
                        {{ $match->match_datetime->format('d.m.Y H:i') }}
                    </div>
                    @endif
                @endif

                {{-- Status badge --}}
                <div class="mt-2">
                    <span class="inline-block text-xs font-600 px-2 py-0.5 rounded uppercase tracking-wider"
                          style="@if($match->status === 'finished') background: rgba(22,163,74,0.2); color: #4ade80;
                                 @elseif($match->status === 'scheduled') background: rgba(59,130,246,0.2); color: #93c5fd;
                                 @else background: rgba(239,68,68,0.2); color: #fca5a5; @endif">
                        {{ ucfirst(str_replace('_', ' ', $match->status)) }}
                    </span>
                </div>
            </div>

            {{-- Away Club --}}
            <div class="flex-1 text-center md:text-left">
                <div class="font-display font-800 text-2xl md:text-4xl text-white leading-tight">
                    {{ $match->awayClub->name }}
                </div>
                <div class="text-xs mt-1" style="color: var(--text-muted);">AWAY</div>
            </div>
        </div>
    </div>

    {{-- Match info bar --}}
    @if($match->match_datetime || $match->stadium || $match->attendance || $match->referee)
    <div class="px-6 py-3 border-t flex flex-wrap gap-6 text-xs" style="border-color: var(--border); color: var(--text-muted);">
        @if($match->match_datetime)
        <div class="flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span>{{ $match->match_datetime->format('d.m.Y, H:i') }}</span>
        </div>
        @endif
        @if($match->stadium)
        <div class="flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
            <span>{{ $match->stadium }}</span>
        </div>
        @endif
        @if($match->attendance)
        <div class="flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>
            <span>{{ number_format($match->attendance) }} widzów</span>
        </div>
        @endif
        @if($match->weather)
        <div class="flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
            <span>{{ $match->weather }}</span>
        </div>
        @endif
        @if($match->referee)
        <div class="flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span>Sędzia: {{ $match->referee }}</span>
        </div>
        @endif
        @if($match->tv_broadcast)
        <div class="flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.82v6.36a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            <span>{{ $match->tv_broadcast }}</span>
        </div>
        @endif
    </div>
    @endif
</div>

{{-- Main content grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Left column: Timeline + Goals + Cards --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Match Timeline --}}
        @if($timeline->count() > 0)
        <div class="animate-in delay-1" style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h2 class="font-display font-700 text-white uppercase tracking-wider text-sm">Przebieg meczu</h2>
            </div>
            <div class="px-5 py-4">
                @foreach($timeline as $event)
                @if(in_array($event->event_type, ['goal', 'own_goal', 'yellow_card', 'red_card', 'second_yellow', 'substitution_out', 'penalty_scored', 'penalty_missed']))
                <div class="timeline-event {{ $event->club_id === $match->home_club_id ? 'flex-row' : 'flex-row-reverse text-right' }}">
                    <div class="timeline-minute">{{ $event->minute_label }}</div>

                    {{-- Icon --}}
                    <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 text-sm
                                @if(in_array($event->event_type, ['goal','own_goal','penalty_scored'])) ring-2 ring-green-500
                                @elseif($event->event_type === 'yellow_card') ring-2 ring-yellow-500
                                @elseif(in_array($event->event_type, ['red_card','second_yellow'])) ring-2 ring-red-500
                                @else ring-2 ring-gray-600
                                @endif"
                         style="background: var(--surface-3);">
                        @if(in_array($event->event_type, ['goal', 'penalty_scored'])) ⚽
                        @elseif($event->event_type === 'own_goal') <span style="color:#ef4444">⚽</span>
                        @elseif($event->event_type === 'yellow_card') 🟨
                        @elseif($event->event_type === 'red_card') 🟥
                        @elseif($event->event_type === 'second_yellow') 🟨🟥
                        @elseif($event->event_type === 'substitution_out') <span style="color:#ef4444;font-size:0.7rem;">▼</span>
                        @elseif($event->event_type === 'penalty_missed') ✗
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-500 text-white truncate">
                            {{ $event->player?->full_name ?? 'Unknown' }}
                            @if($event->event_type === 'own_goal')
                                <span class="text-xs ml-1" style="color: #ef4444;">(własna bramka)</span>
                            @endif
                        </div>
                        @if($event->relatedPlayer && $event->event_type === 'substitution_out')
                        <div class="text-xs" style="color: var(--text-muted);">
                            ↑ {{ $event->relatedPlayer->full_name }}
                        </div>
                        @elseif($event->relatedPlayer && in_array($event->event_type, ['goal']))
                        <div class="text-xs" style="color: var(--text-muted);">
                            assist: {{ $event->relatedPlayer->full_name }}
                        </div>
                        @endif
                        <div class="text-xs" style="color: var(--text-muted);">{{ $event->club->name }}</div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
        @endif

        {{-- Goals --}}
        @if($goalEvents->count() > 0)
        <div class="animate-in delay-2" style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h2 class="font-display font-700 text-white uppercase tracking-wider text-sm">Bramki</h2>
            </div>
            <div class="divide-y" style="border-color: var(--border);">
                @foreach($goalEvents as $event)
                <div class="px-5 py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="text-lg">⚽</span>
                        <div>
                            <div class="text-sm font-500 text-white">
                                {{ $event->player?->full_name ?? 'Unknown' }}
                                @if($event->event_type === 'own_goal')
                                    <span class="text-xs ml-1" style="color: #ef4444;">(OG)</span>
                                @elseif($event->event_type === 'penalty_scored')
                                    <span class="text-xs ml-1" style="color: var(--text-muted);">(P)</span>
                                @endif
                            </div>
                            <div class="text-xs" style="color: var(--text-muted);">{{ $event->club->name }}</div>
                        </div>
                    </div>
                    <div class="font-display font-700 text-white text-lg">{{ $event->minute_label }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Cards --}}
        @if($cardEvents->count() > 0)
        <div class="animate-in delay-2" style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h2 class="font-display font-700 text-white uppercase tracking-wider text-sm">Kartki</h2>
            </div>
            <div class="divide-y" style="border-color: var(--border);">
                @foreach($cardEvents as $event)
                <div class="px-5 py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span>
                            @if($event->event_type === 'yellow_card') 🟨
                            @elseif($event->event_type === 'red_card') 🟥
                            @elseif($event->event_type === 'second_yellow') 🟨🟥
                            @endif
                        </span>
                        <div>
                            <div class="text-sm font-500 text-white">{{ $event->player?->full_name ?? 'Unknown' }}</div>
                            <div class="text-xs" style="color: var(--text-muted);">{{ $event->club->name }}</div>
                        </div>
                    </div>
                    <div class="font-display font-700 text-white text-lg">{{ $event->minute_label }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Substitutions --}}
        @if($subEvents->count() > 0)
        <div class="animate-in delay-3" style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h2 class="font-display font-700 text-white uppercase tracking-wider text-sm">Zmiany</h2>
            </div>
            <div class="divide-y" style="border-color: var(--border);">
                @foreach($subEvents as $event)
                <div class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0 text-sm">
                            <span style="color: #ef4444;">▼</span>
                            <span style="color: #4ade80;">▲</span>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm">
                                <span style="color: #ef4444;">{{ $event->player?->full_name ?? 'Unknown' }}</span>
                                @if($event->relatedPlayer)
                                <span class="mx-1" style="color: var(--text-muted);">→</span>
                                <span style="color: #4ade80;">{{ $event->relatedPlayer->full_name }}</span>
                                @endif
                            </div>
                            <div class="text-xs mt-0.5" style="color: var(--text-muted);">{{ $event->club->name }}</div>
                        </div>
                        <div class="font-display font-700 text-white">{{ $event->minute_label }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Match report --}}
        @if($match->match_report)
        <div style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h2 class="font-display font-700 text-white uppercase tracking-wider text-sm">Relacja z meczu</h2>
            </div>
            <div class="px-5 py-4 text-sm leading-relaxed" style="color: var(--text-muted);">
                {!! nl2br(e($match->match_report)) !!}
            </div>
        </div>
        @endif

        {{-- Highlight video --}}
        @if($match->highlight_video_url)
        <div style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h2 class="font-display font-700 text-white uppercase tracking-wider text-sm">Video</h2>
            </div>
            <div class="p-4">
                <div class="aspect-video rounded overflow-hidden" style="background: black;">
                    <iframe
                        src="{{ $match->highlight_video_url }}"
                        class="w-full h-full"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
        @endif

    </div>

    {{-- Right column: Lineups --}}
    <div class="space-y-6">

        {{-- Home lineup --}}
        @if($homeLineup->count() > 0)
        <div class="animate-in delay-1" style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h3 class="font-display font-700 text-white text-sm">{{ $match->homeClub->name }}</h3>
                <div class="text-xs mt-0.5" style="color: var(--text-muted);">Skład podstawowy</div>
            </div>
            <div class="px-5 py-3 space-y-1">
                @foreach($homeLineup as $mp)
                <div class="flex items-center gap-3 py-1">
                    <span class="w-6 text-right text-xs font-600 font-display" style="color: var(--text-muted);">
                        {{ $mp->shirt_number ?? '' }}
                    </span>
                    <span class="inline-block text-xs px-1.5 py-0.5 rounded font-600"
                          style="background: var(--surface-3); color: var(--text-muted); min-width: 2.5rem; text-align: center;">
                        {{ $mp->position ?? '–' }}
                    </span>
                    <a href="{{ route('players.show', $mp->player) }}"
                       class="text-sm text-white hover:underline transition-colors flex-1 truncate">
                        {{ $mp->player->full_name }}
                    </a>
                    <span class="text-xs" style="color: var(--text-muted);">{{ $mp->minutes_played }}'</span>
                </div>
                @endforeach
            </div>

            @if($homeSubs->count() > 0)
            <div class="px-5 py-3 border-t" style="border-color: var(--border);">
                <div class="text-xs font-600 mb-2 uppercase tracking-wider" style="color: var(--text-muted);">Rezerwowi</div>
                @foreach($homeSubs as $mp)
                <div class="flex items-center gap-3 py-1">
                    <span class="w-6 text-right text-xs font-600 font-display" style="color: var(--text-muted);">
                        {{ $mp->shirt_number ?? '' }}
                    </span>
                    <span class="inline-block text-xs px-1.5 py-0.5 rounded font-600"
                          style="background: var(--surface-3); color: var(--text-muted); min-width: 2.5rem; text-align: center;">
                        {{ $mp->position ?? '–' }}
                    </span>
                    <a href="{{ route('players.show', $mp->player) }}"
                       class="text-sm hover:text-white transition-colors flex-1 truncate"
                       style="color: var(--text-muted);">
                        {{ $mp->player->full_name }}
                    </a>
                    @if($mp->minutes_played > 0)
                    <span class="text-xs" style="color: var(--text-muted);">{{ $mp->minutes_played }}'</span>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif

        {{-- Away lineup --}}
        @if($awayLineup->count() > 0)
        <div class="animate-in delay-2" style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h3 class="font-display font-700 text-white text-sm">{{ $match->awayClub->name }}</h3>
                <div class="text-xs mt-0.5" style="color: var(--text-muted);">Skład podstawowy</div>
            </div>
            <div class="px-5 py-3 space-y-1">
                @foreach($awayLineup as $mp)
                <div class="flex items-center gap-3 py-1">
                    <span class="w-6 text-right text-xs font-600 font-display" style="color: var(--text-muted);">
                        {{ $mp->shirt_number ?? '' }}
                    </span>
                    <span class="inline-block text-xs px-1.5 py-0.5 rounded font-600"
                          style="background: var(--surface-3); color: var(--text-muted); min-width: 2.5rem; text-align: center;">
                        {{ $mp->position ?? '–' }}
                    </span>
                    <a href="{{ route('players.show', $mp->player) }}"
                       class="text-sm text-white hover:underline transition-colors flex-1 truncate">
                        {{ $mp->player->full_name }}
                    </a>
                    <span class="text-xs" style="color: var(--text-muted);">{{ $mp->minutes_played }}'</span>
                </div>
                @endforeach
            </div>

            @if($awaySubs->count() > 0)
            <div class="px-5 py-3 border-t" style="border-color: var(--border);">
                <div class="text-xs font-600 mb-2 uppercase tracking-wider" style="color: var(--text-muted);">Rezerwowi</div>
                @foreach($awaySubs as $mp)
                <div class="flex items-center gap-3 py-1">
                    <span class="w-6 text-right text-xs font-600 font-display" style="color: var(--text-muted);">
                        {{ $mp->shirt_number ?? '' }}
                    </span>
                    <span class="inline-block text-xs px-1.5 py-0.5 rounded font-600"
                          style="background: var(--surface-3); color: var(--text-muted); min-width: 2.5rem; text-align: center;">
                        {{ $mp->position ?? '–' }}
                    </span>
                    <a href="{{ route('players.show', $mp->player) }}"
                       class="text-sm hover:text-white transition-colors flex-1 truncate"
                       style="color: var(--text-muted);">
                        {{ $mp->player->full_name }}
                    </a>
                    @if($mp->minutes_played > 0)
                    <span class="text-xs" style="color: var(--text-muted);">{{ $mp->minutes_played }}'</span>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif

        {{-- Quick stats --}}
        @if($match->is_finished)
        <div style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h3 class="font-display font-700 text-white text-sm">Statystyki meczu</h3>
            </div>
            <div class="px-5 py-4 space-y-3 text-sm">
                @php
                    $homeGoals = $match->events->where('club_id', $match->home_club_id)->whereIn('event_type', ['goal','penalty_scored'])->count();
                    $awayGoals = $match->events->where('club_id', $match->away_club_id)->whereIn('event_type', ['goal','penalty_scored'])->count();
                    $homeYellow = $match->events->where('club_id', $match->home_club_id)->where('event_type', 'yellow_card')->count();
                    $awayYellow = $match->events->where('club_id', $match->away_club_id)->where('event_type', 'yellow_card')->count();
                    $homeRed = $match->events->where('club_id', $match->home_club_id)->whereIn('event_type', ['red_card','second_yellow'])->count();
                    $awayRed = $match->events->where('club_id', $match->away_club_id)->whereIn('event_type', ['red_card','second_yellow'])->count();
                @endphp

                @foreach([
                    ['Gole', $homeGoals, $awayGoals],
                    ['Żółte kartki', $homeYellow, $awayYellow],
                    ['Czerwone kartki', $homeRed, $awayRed],
                ] as [$label, $home, $away])
                <div>
                    <div class="flex justify-between text-xs mb-1" style="color: var(--text-muted);">
                        <span class="font-600 text-white">{{ $home }}</span>
                        <span>{{ $label }}</span>
                        <span class="font-600 text-white">{{ $away }}</span>
                    </div>
                    <div class="flex gap-1 h-1.5">
                        @php $total = max($home + $away, 1); @endphp
                        <div class="rounded-l" style="background: var(--stal-blue); flex: {{ $home }}; min-width: {{ $home > 0 ? '4px' : '0' }};"></div>
                        <div class="rounded-r" style="background: #444; flex: {{ $away }}; min-width: {{ $away > 0 ? '4px' : '0' }};"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>

@endsection
