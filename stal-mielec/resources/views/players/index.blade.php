{{-- resources/views/players/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Zawodnicy – Stal Mielec Archive')

@section('content')
<div class="mb-6 animate-in">
    <h1 class="font-display font-900 text-4xl text-white uppercase mb-1">Zawodnicy</h1>
    <p class="text-sm" style="color: var(--text-muted);">Baza wszystkich zawodników Stal Mielec</p>
</div>

{{-- Filters --}}
<form method="GET" class="mb-6 flex flex-wrap gap-3 animate-in delay-1">
    <select name="position" class="px-3 py-2 rounded text-sm"
            style="background: var(--surface-2); border: 1px solid var(--border); color: var(--text);"
            onchange="this.form.submit()">
        <option value="">Wszystkie pozycje</option>
        @foreach($positions as $key => $label)
        <option value="{{ $key }}" {{ request('position') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>

    <select name="status" class="px-3 py-2 rounded text-sm"
            style="background: var(--surface-2); border: 1px solid var(--border); color: var(--text);"
            onchange="this.form.submit()">
        <option value="">Wszyscy zawodnicy</option>
        @foreach($statuses as $key => $label)
        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>

    <div class="flex-1 min-w-48">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Szukaj zawodnika..."
               class="w-full px-3 py-2 rounded text-sm"
               style="background: var(--surface-2); border: 1px solid var(--border); color: var(--text);">
    </div>
    <button type="submit" class="px-4 py-2 rounded text-sm font-600 text-white" style="background: var(--stal-blue);">
        Filtruj
    </button>
</form>

{{-- Player grid --}}
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 animate-in delay-2">
    @forelse($players as $player)
    <a href="{{ route('players.show', $player) }}"
       class="group rounded-lg overflow-hidden transition-all hover:border-blue-700"
       style="background: var(--surface-2); border: 1px solid var(--border);">
        <div class="aspect-square relative overflow-hidden" style="background: var(--surface-3);">
            <img src="{{ $player->photo_url }}"
                 alt="{{ $player->full_name }}"
                 class="w-full h-full object-cover transition-transform group-hover:scale-105"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
            <div class="w-full h-full absolute inset-0 items-center justify-center text-4xl font-display font-900 hidden"
                 style="color: var(--stal-blue); background: var(--surface-3);">
                {{ mb_substr($player->full_name, 0, 1) }}
            </div>
            @if($player->shirt_number)
            <div class="absolute top-2 right-2 font-display font-900 text-xs px-1.5 py-0.5 rounded"
                 style="background: rgba(0,61,165,0.8); color: white;">#{{ $player->shirt_number }}</div>
            @endif
            @if($player->is_stal_mielec_legend)
            <div class="absolute top-2 left-2 text-xs" style="color: var(--gold);">★</div>
            @endif
        </div>
        <div class="p-3">
            <div class="font-600 text-white text-xs leading-tight truncate group-hover:underline">
                {{ $player->full_name }}
            </div>
            <div class="flex items-center justify-between mt-1">
                <span class="text-xs" style="color: var(--text-muted);">{{ $player->position_label }}</span>
                <span class="text-xs w-2 h-2 rounded-full inline-block flex-shrink-0"
                      style="background: {{ $player->status_in_club === 'active' ? '#16a34a' : '#6b7280' }};"></span>
            </div>
        </div>
    </a>
    @empty
    <div class="col-span-full text-center py-12" style="color: var(--text-muted);">
        Brak zawodników spełniających kryteria.
    </div>
    @endforelse
</div>

<div class="mt-6">{{ $players->links() }}</div>

@endsection
