{{-- resources/views/admin/seasons/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Sezony')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="text-sm" style="color: var(--text-muted);">{{ $seasons->total() }} sezonów</div>
    <a href="{{ route('admin.seasons.create') }}" class="btn-primary">+ Nowy sezon</a>
</div>

<div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border);">
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Sezon</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Rozgrywki</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Lata</th>
                <th class="px-4 py-3 text-right text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($seasons as $season)
            <tr style="border-bottom: 1px solid var(--border);" onmouseover="this.style.background='var(--surface-3)'" onmouseout="this.style.background=''">
                <td class="px-4 py-3 font-display font-700 text-white text-lg">{{ $season->season_name }}</td>
                <td class="px-4 py-3 text-sm" style="color: var(--text-muted);">{{ $season->competition->name }}</td>
                <td class="px-4 py-3 text-sm" style="color: var(--text-muted);">{{ $season->start_year }}–{{ $season->end_year }}</td>
                <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('seasons.show', $season) }}" class="text-xs" style="color: var(--text-muted);" target="_blank">Podgląd</a>
                        <a href="{{ route('admin.seasons.edit', $season) }}" class="text-xs" style="color: var(--stal-blue);">Edytuj</a>
                        <form action="{{ route('admin.seasons.destroy', $season) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-400" onclick="return confirm('Usuń sezon?')">Usuń</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-12 text-center text-sm" style="color: var(--text-muted);">Brak sezonów.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $seasons->links() }}</div>
@endsection
