{{-- resources/views/competitions/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Rozgrywki – Stal Mielec Archive')

@section('content')
<div class="mb-6 animate-in">
    <h1 class="font-display font-900 text-4xl text-white uppercase mb-1">Rozgrywki</h1>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 animate-in delay-1">
    @foreach($competitions as $competition)
    <a href="{{ route('competitions.show', $competition) }}"
       class="group rounded-lg p-5 transition-all hover:border-blue-700"
       style="background: var(--surface-2); border: 1px solid var(--border);">
        <div class="flex items-start justify-between">
            <div>
                <div class="font-display font-800 text-xl text-white group-hover:text-blue-400 transition-colors">
                    {{ $competition->name }}
                </div>
                <div class="text-xs mt-1" style="color: var(--text-muted);">
                    {{ $competition->country }} · {{ ucfirst($competition->type) }}
                    @if($competition->level) · Poziom {{ $competition->level }} @endif
                </div>
            </div>
            <span class="font-display font-900 text-3xl" style="color: var(--border);">{{ $competition->seasons_count }}</span>
        </div>
        @if($competition->description)
        <p class="text-xs mt-3 leading-relaxed" style="color: var(--text-muted);">
            {{ Str::limit($competition->description, 100) }}
        </p>
        @endif
    </a>
    @endforeach
</div>
@endsection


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

<h2 class="font-display font-700 text-white uppercase tracking-wider text-sm mb-4 animate-in delay-1">Sezony</h2>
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


{{-- resources/views/coaches/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Trenerzy – Stal Mielec Archive')

@section('content')
<div class="mb-6 animate-in">
    <h1 class="font-display font-900 text-4xl text-white uppercase mb-1">Trenerzy</h1>
    <p class="text-sm" style="color: var(--text-muted);">Historia szkoleniowców Stal Mielec</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 animate-in delay-1">
    @forelse($coaches as $coach)
    <a href="{{ route('coaches.show', $coach) }}"
       class="group rounded-lg overflow-hidden transition-all hover:border-blue-700"
       style="background: var(--surface-2); border: 1px solid var(--border);">
        <div class="p-5 flex items-center gap-4">
            <div class="w-14 h-14 rounded-full overflow-hidden flex-shrink-0"
                 style="background: var(--surface-3); border: 2px solid var(--border);">
                <img src="{{ $coach->photo_url }}" alt="{{ $coach->full_name }}"
                     class="w-full h-full object-cover"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                <div class="w-full h-full items-center justify-center text-xl font-display font-900 hidden"
                     style="color: var(--stal-blue);">
                    {{ mb_substr($coach->full_name, 0, 1) }}
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-600 text-white group-hover:underline truncate">{{ $coach->full_name }}</div>
                <div class="text-xs mt-0.5" style="color: var(--text-muted);">{{ $coach->nationality ?? '' }}</div>
                @if($coach->periods_count > 0)
                <div class="text-xs mt-1" style="color: var(--text-muted);">
                    {{ $coach->periods_count }} {{ $coach->periods_count === 1 ? 'okres' : 'okresy' }}
                </div>
                @endif
            </div>
        </div>
    </a>
    @empty
    <div class="col-span-full text-center py-12" style="color: var(--text-muted);">Brak trenerów.</div>
    @endforelse
</div>

<div class="mt-6">{{ $coaches->links() }}</div>
@endsection
