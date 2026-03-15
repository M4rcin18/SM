{{-- resources/views/coaches/show.blade.php --}}
@extends('layouts.app')
@section('title', $title)

@section('content')
<nav class="text-xs mb-6 flex items-center gap-2" style="color: var(--text-muted);">
    <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
    <span>›</span>
    <a href="{{ route('coaches.index') }}" class="hover:text-white transition-colors">Trenerzy</a>
    <span>›</span>
    <span class="text-white">{{ $coach->full_name }}</span>
</nav>

<div class="mb-8 animate-in" style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
    <div class="p-6 md:p-8 flex items-start gap-6 flex-wrap">
        <div class="w-24 h-24 rounded-lg overflow-hidden flex-shrink-0"
             style="background: var(--surface-3); border: 2px solid var(--border);">
            <img src="{{ $coach->photo_url }}" alt="{{ $coach->full_name }}"
                 class="w-full h-full object-cover"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
            <div class="w-full h-full items-center justify-center text-3xl font-display font-900 hidden"
                 style="color: var(--stal-blue);">
                {{ mb_substr($coach->full_name, 0, 1) }}
            </div>
        </div>
        <div class="flex-1">
            <h1 class="font-display font-900 text-4xl md:text-5xl text-white uppercase leading-none mb-3">
                {{ $coach->full_name }}
            </h1>
            <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm" style="color: var(--text-muted);">
                @if($coach->birth_date)
                <div>Data urodzenia: <span class="text-white">{{ $coach->birth_date->format('d.m.Y') }} ({{ $coach->age }} lat)</span></div>
                @endif
                @if($coach->birth_place)
                <div>Miejsce urodzenia: <span class="text-white">{{ $coach->birth_place }}</span></div>
                @endif
                @if($coach->nationality)
                <div>Narodowość: <span class="text-white">{{ $coach->nationality }}</span></div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Stats --}}
@if($stats)
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 animate-in delay-1">
    @foreach([
        ['Mecze', $stats['matches'], null],
        ['Wygrane', $stats['wins'], 'green'],
        ['Remisy', $stats['draws'], 'yellow'],
        ['Porażki', $stats['losses'], 'red'],
    ] as [$label, $value, $color])
    <div class="stat-card text-center">
        <div class="font-display font-900 text-4xl mb-1
                    @if($color === 'green') text-green-400
                    @elseif($color === 'yellow') text-yellow-400
                    @elseif($color === 'red') text-red-400
                    @else text-white @endif">
            {{ $value }}
        </div>
        <div class="text-xs uppercase tracking-wider" style="color: var(--text-muted);">{{ $label }}</div>
    </div>
    @endforeach
</div>

<div class="stat-card mb-8 animate-in delay-1">
    <div class="flex items-center justify-between mb-2">
        <span class="text-sm" style="color: var(--text-muted);">Wskaźnik wygranych</span>
        <span class="font-display font-900 text-2xl" style="color: #4ade80;">{{ $stats['win_percentage'] }}%</span>
    </div>
    <div class="h-2 rounded-full overflow-hidden" style="background: var(--surface-3);">
        <div class="h-full rounded-full" style="background: #16a34a; width: {{ $stats['win_percentage'] }}%;"></div>
    </div>
</div>
@endif

{{-- Coaching periods --}}
<div class="animate-in delay-2" style="background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
    <div class="px-5 py-4 border-b" style="border-color: var(--border);">
        <h2 class="font-display font-700 text-white uppercase tracking-wider text-sm">Okresy pracy trenerskiej</h2>
    </div>
    <div class="divide-y" style="border-color: var(--border);">
        @forelse($coach->periods as $period)
        <div class="px-5 py-4 flex items-center justify-between">
            <div>
                <div class="font-600 text-white">{{ $period->club->name }}</div>
                <div class="text-sm mt-0.5" style="color: var(--text-muted);">
                    {{ $period->start_date->format('d.m.Y') }} –
                    {{ $period->end_date ? $period->end_date->format('d.m.Y') : 'obecnie' }}
                </div>
            </div>
            <div class="text-right">
                <div class="text-xs" style="color: var(--text-muted);">{{ $period->duration }}</div>
                @if($period->is_active)
                <span class="text-xs px-2 py-0.5 rounded font-600" style="background: rgba(22,163,74,0.15); color: #4ade80;">Aktywny</span>
                @endif
            </div>
        </div>
        @empty
        <div class="px-5 py-8 text-center text-sm" style="color: var(--text-muted);">Brak danych o okresach.</div>
        @endforelse
    </div>
</div>

@endsection
