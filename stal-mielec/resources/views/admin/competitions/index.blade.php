{{-- resources/views/admin/competitions/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Rozgrywki')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="text-sm" style="color: var(--text-muted);">{{ $competitions->count() }} rozgrywek</div>
    <a href="{{ route('admin.competitions.create') }}" class="btn-primary">+ Nowe rozgrywki</a>
</div>

<div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border);">
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Nazwa</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Kraj</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Typ</th>
                <th class="px-4 py-3 text-center text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Sezony</th>
                <th class="px-4 py-3 text-right text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($competitions as $comp)
            <tr style="border-bottom: 1px solid var(--border);" onmouseover="this.style.background='var(--surface-3)'" onmouseout="this.style.background=''">
                <td class="px-4 py-3 font-500 text-white">{{ $comp->name }}</td>
                <td class="px-4 py-3 text-sm" style="color: var(--text-muted);">{{ $comp->country }}</td>
                <td class="px-4 py-3 text-sm" style="color: var(--text-muted);">{{ ucfirst($comp->type) }}</td>
                <td class="px-4 py-3 text-center text-sm text-white">{{ $comp->seasons_count }}</td>
                <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.competitions.edit', $comp) }}" class="text-xs" style="color: var(--stal-blue);">Edytuj</a>
                        <form action="{{ route('admin.competitions.destroy', $comp) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-400" onclick="return confirm('Usuń?')">Usuń</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-12 text-center text-sm" style="color: var(--text-muted);">Brak rozgrywek.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
