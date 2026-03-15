{{-- resources/views/admin/players/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Zawodnicy')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="text-sm" style="color: var(--text-muted);">{{ $players->total() }} zawodników</div>
    <a href="{{ route('admin.players.create') }}" class="btn-primary">+ Nowy zawodnik</a>
</div>

<div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border);">
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">#</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Zawodnik</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Pozycja</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Narodowość</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Status</th>
                <th class="px-4 py-3 text-right text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($players as $player)
            <tr style="border-bottom: 1px solid var(--border);" onmouseover="this.style.background='var(--surface-3)'" onmouseout="this.style.background=''">
                <td class="px-4 py-3 font-display font-700" style="color: var(--text-muted);">{{ $player->shirt_number ?? '–' }}</td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full overflow-hidden flex-shrink-0" style="background: var(--surface-3);">
                            <img src="{{ $player->photo_url }}" alt="" class="w-full h-full object-cover" onerror="this.style.display='none'">
                        </div>
                        <div>
                            <div class="text-sm font-500 text-white">{{ $player->full_name }}</div>
                            @if($player->is_stal_mielec_legend)
                            <div class="text-xs" style="color: var(--gold);">★ Legenda</div>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3 text-sm" style="color: var(--text-muted);">{{ $player->position_label }}</td>
                <td class="px-4 py-3 text-sm" style="color: var(--text-muted);">{{ $player->nationality ?? '–' }}</td>
                <td class="px-4 py-3">
                    <span class="text-xs px-2 py-0.5 rounded font-600"
                          style="@if($player->status_in_club === 'active') background: rgba(22,163,74,0.15); color: #4ade80;
                                 @elseif($player->status_in_club === 'loan') background: rgba(234,179,8,0.15); color: #fbbf24;
                                 @else background: var(--surface-3); color: var(--text-muted); @endif">
                        {{ \App\Models\Player::STATUSES[$player->status_in_club] ?? $player->status_in_club }}
                    </span>
                </td>
                <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('players.show', $player) }}" class="text-xs" style="color: var(--text-muted);" target="_blank">Podgląd</a>
                        <a href="{{ route('admin.players.edit', $player) }}" class="text-xs" style="color: var(--stal-blue);">Edytuj</a>
                        <form action="{{ route('admin.players.destroy', $player) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-400" onclick="return confirm('Usuń zawodnika?')">Usuń</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-12 text-center text-sm" style="color: var(--text-muted);">Brak zawodników.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $players->links() }}</div>
@endsection
