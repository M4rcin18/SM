@extends('layouts.app')

@section('title', $title)
@section('meta_description', "Profil zawodnika {$player->full_name} – statystyki, transfery i historia w Stal Mielec")

@section('content')

{{-- Breadcrumb --}}
<nav class="text-xs mb-6 flex items-center gap-2" style="color: var(--text-muted);">
    <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
    <span>›</span>
    <a href="{{ route('players.index') }}" class="hover:text-white transition-colors">Zawodnicy</a>
    <span>›</span>
    <span class="text-white">{{ $player->full_name }}</span>
</nav>

{{-- Player header --}}
<div class="mb-8 animate-in rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
    <div class="p-6 md:p-8">
        <div class="flex items-start gap-6 flex-wrap">

            {{-- Avatar --}}
            <div class="w-24 h-24 md:w-32 md:h-32 rounded-lg overflow-hidden flex-shrink-0"
                 style="background: var(--surface-3); border: 2px solid var(--border);">
                <img src="{{ $player->photo_url }}"
                     alt="{{ $player->full_name }}"
                     class="w-full h-full object-cover"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                <div class="w-full h-full items-center justify-center text-4xl font-display font-900 hidden"
                     style="color: var(--stal-blue);">
                    {{ mb_substr($player->full_name, 0, 1) }}
                </div>
            </div>

            {{-- Info --}}
            <div class="flex-1">
                <div class="flex flex-wrap items-start gap-3 mb-2">
                    @if($player->shirt_number)
                    <span class="font-display font-900 text-5xl md:text-7xl leading-none"
                          style="color: var(--stal-blue); opacity: 0.6;">#{{ $player->shirt_number }}</span>
                    @endif
                    <div>
                        <h1 class="font-display font-900 text-3xl md:text-5xl text-white leading-none uppercase">
                            {{ $player->full_name }}
                        </h1>
                        <div class="flex items-center gap-3 mt-2 flex-wrap">
                            <span class="inline-block font-display font-700 text-xs px-2 py-1 rounded uppercase tracking-wider"
                                  style="background: var(--surface-3); color: var(--text-muted); border: 1px solid var(--border);">
                                {{ $player->position_label }}
                            </span>
                            <span class="text-xs px-2 py-1 rounded font-600 uppercase tracking-wider
                                         @if($player->status_in_club === 'active') text-green-400
                                         @elseif($player->status_in_club === 'loan') text-yellow-400
                                         @else text-gray-400 @endif">
                                {{ $player->status_in_club === 'active' ? 'Aktywny' : ($player->status_in_club === 'loan' ? 'Wypożyczony' : 'Nieaktywny') }}
                            </span>
                            @if($player->is_stal_mielec_legend)
                            <span class="text-xs px-2 py-1 rounded font-600" style="background: rgba(201,168,76,0.15); color: var(--gold);">
                                ★ Legenda klubu
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Personal details --}}
                <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm mt-4" style="color: var(--text-muted);">
                    @if($player->birth_date)
                    <div>
                        <span class="font-600" style="color: var(--text-muted);">Data urodzenia</span>
                        <span class="ml-2 text-white">{{ $player->birth_date->format('d.m.Y') }} ({{ $player->age }} lat)</span>
                    </div>
                    @endif
                    @if($player->birth_place)
                    <div>
                        <span class="font-600">Miejsce urodzenia</span>
                        <span class="ml-2 text-white">{{ $player->birth_place }}</span>
                    </div>
                    @endif
                    @if($player->nationality)
                    <div>
                        <span class="font-600">Narodowość</span>
                        <span class="ml-2 text-white">{{ $player->nationality }}</span>
                    </div>
                    @endif
                    @if($player->height)
                    <div>
                        <span class="font-600">Wzrost</span>
                        <span class="ml-2 text-white">{{ $player->height }} cm</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Overall stats grid --}}
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3 mb-8 animate-in delay-1">
    @php
        $statItems = [
            ['Mecze', $stats['total_matches'], null],
            ['Starty', $stats['starting_matches'], null],
            ['Wej. z ławki', $stats['substitute_in'], null],
            ['Minuty', number_format($stats['minutes_played']), null],
            ['Gole', $stats['goals'], 'green'],
            ['Asysty', $stats['assists'], 'blue'],
            ['Żółte kartki', $stats['yellow_cards'], 'yellow'],
        ];
        if ($player->position === 'GK') {
            $statItems[] = ['Czyste konto', $stats['clean_sheets'], 'green'];
        }
    @endphp

    @foreach($statItems as [$label, $value, $color])
    <div class="stat-card text-center">
        <div class="font-display font-900 text-3xl mb-1
                    @if($color === 'green') text-green-400
                    @elseif($color === 'blue') text-blue-400
                    @elseif($color === 'yellow') text-yellow-400
                    @else text-white @endif">
            {{ $value }}
        </div>
        <div class="text-xs uppercase tracking-wider" style="color: var(--text-muted);">{{ $label }}</div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Stats by season --}}
    <div class="lg:col-span-2 animate-in delay-2">
        @if($statsBySeason->count() > 0)
        <div style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h2 class="font-display font-700 text-white uppercase tracking-wider text-sm">Statystyki według sezonu</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Sezon</th>
                            <th>Rozgrywki</th>
                            <th class="text-center">M</th>
                            <th class="text-center">Starty</th>
                            <th class="text-center">Min</th>
                            <th class="text-center">Gole</th>
                            <th class="text-center">As</th>
                            <th class="text-center">ŻK</th>
                            <th class="text-center">CK</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statsBySeason as $row)
                        <tr>
                            <td class="font-600 text-white whitespace-nowrap">{{ $row->season_name }}</td>
                            <td style="color: var(--text-muted);" class="text-xs">{{ $row->competition_name }}</td>
                            <td class="text-center">{{ $row->matches }}</td>
                            <td class="text-center" style="color: var(--text-muted);">{{ $row->starts }}</td>
                            <td class="text-center" style="color: var(--text-muted);">{{ number_format($row->minutes) }}</td>
                            <td class="text-center font-700" style="color: #4ade80;">{{ $row->goals }}</td>
                            <td class="text-center font-700" style="color: #60a5fa;">{{ $row->assists }}</td>
                            <td class="text-center" style="color: #fbbf24;">{{ $row->yellow_cards }}</td>
                            <td class="text-center" style="color: #f87171;">{{ $row->red_cards }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- Biography --}}
        @if($player->biography)
        <div class="mt-6" style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h2 class="font-display font-700 text-white uppercase tracking-wider text-sm">Biografia</h2>
            </div>
            <div class="px-5 py-4 text-sm leading-relaxed" style="color: var(--text-muted);">
                {!! nl2br(e($player->biography)) !!}
            </div>
        </div>
        @endif
    </div>

    {{-- Right column: Transfers --}}
    <div class="space-y-6 animate-in delay-3">

        {{-- Transfer history --}}
        @if($player->transfers->count() > 0)
        <div style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <div class="px-5 py-4 border-b" style="border-color: var(--border);">
                <h2 class="font-display font-700 text-white uppercase tracking-wider text-sm">Historia transferów</h2>
            </div>
            <div class="divide-y" style="border-color: var(--border);">
                @foreach($player->transfers as $transfer)
                <div class="px-5 py-4">
                    <div class="flex items-center gap-2 text-xs mb-2">
                        <span class="font-600 text-white">{{ $transfer->transfer_date->format('d.m.Y') }}</span>
                        <span class="px-1.5 py-0.5 rounded" style="background: var(--surface-3); color: var(--text-muted);">
                            {{ $transfer->transfer_type_label }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                        <div class="flex-1 text-right">
                            <div style="color: var(--text-muted);">{{ $transfer->fromClub?->name ?? '–' }}</div>
                        </div>
                        <div class="flex-shrink-0 px-2" style="color: var(--gold);">→</div>
                        <div class="flex-1">
                            <div class="text-white font-500">{{ $transfer->toClub?->name ?? '–' }}</div>
                        </div>
                    </div>
                    <div class="text-xs mt-1.5 text-right" style="color: var(--gold);">
                        {{ $transfer->formatted_fee }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Quick stat: goals per match --}}
        @if($stats['total_matches'] > 0)
        <div class="stat-card">
            <div class="text-xs uppercase tracking-wider mb-3" style="color: var(--text-muted);">Wskaźniki wydajności</div>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span style="color: var(--text-muted);">Gole / mecz</span>
                    <span class="font-600 text-white">{{ $stats['goals_per_match'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span style="color: var(--text-muted);">Min / mecz</span>
                    <span class="font-600 text-white">
                        {{ $stats['total_matches'] > 0 ? round($stats['minutes_played'] / $stats['total_matches']) : 0 }}
                    </span>
                </div>
                @if($stats['total_matches'] > 0)
                <div class="flex justify-between">
                    <span style="color: var(--text-muted);">Wskaźnik startów</span>
                    <span class="font-600 text-white">
                        {{ round(($stats['starting_matches'] / $stats['total_matches']) * 100) }}%
                    </span>
                </div>
                @endif
            </div>
        </div>
        @endif

    </div>
</div>

@endsection
