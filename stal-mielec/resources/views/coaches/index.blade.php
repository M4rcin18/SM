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
