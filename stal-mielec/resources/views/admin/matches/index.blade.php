{{-- resources/views/admin/matches/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Mecze')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="text-sm" style="color: var(--text-muted);">{{ $matches->total() }} meczów łącznie</div>
    <a href="{{ route('admin.matches.create') }}" class="btn-primary">+ Nowy mecz</a>
</div>

<div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border);">
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Data</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Mecz</th>
                <th class="px-4 py-3 text-center text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Wynik</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Sezon</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Status</th>
                <th class="px-4 py-3 text-right text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($matches as $match)
            <tr style="border-bottom: 1px solid var(--border);" onmouseover="this.style.background='var(--surface-3)'" onmouseout="this.style.background=''">
                <td class="px-4 py-3 text-sm whitespace-nowrap" style="color: var(--text-muted);">
                    {{ $match->match_datetime?->format('d.m.Y') ?? '–' }}
                </td>
                <td class="px-4 py-3">
                    <div class="text-sm font-500 text-white">
                        {{ $match->homeClub->name }} vs {{ $match->awayClub->name }}
                    </div>
                </td>
                <td class="px-4 py-3 text-center">
                    @if($match->is_finished)
                        <span class="font-display font-700 text-white">{{ $match->home_score }} – {{ $match->away_score }}</span>
                    @else
                        <span class="text-xs" style="color: var(--text-muted);">–</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-xs" style="color: var(--text-muted);">
                    {{ $match->season->competition->name }} {{ $match->season->season_name }}
                </td>
                <td class="px-4 py-3">
                    <span class="text-xs px-2 py-0.5 rounded font-600 uppercase"
                          style="@if($match->status === 'finished') background: rgba(22,163,74,0.15); color: #4ade80;
                                 @elseif($match->status === 'scheduled') background: rgba(59,130,246,0.15); color: #93c5fd;
                                 @else background: rgba(239,68,68,0.15); color: #fca5a5; @endif">
                        {{ $match->status }}
                    </span>
                </td>
                <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.matches.show', $match) }}" class="text-xs" style="color: var(--stal-blue);">Zarządzaj</a>
                        <a href="{{ route('admin.matches.edit', $match) }}" class="text-xs" style="color: var(--text-muted);">Edytuj</a>
                        <form action="{{ route('admin.matches.destroy', $match) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-400 hover:text-red-300"
                                    onclick="return confirm('Usuń mecz?')">Usuń</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-12 text-center text-sm" style="color: var(--text-muted);">Brak meczów.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $matches->links() }}</div>
@endsection
