{{-- resources/views/admin/coaches/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Trenerzy')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="text-sm" style="color: var(--text-muted);">{{ $coaches->total() }} trenerów</div>
    <a href="{{ route('admin.coaches.create') }}" class="btn-primary">+ Nowy trener</a>
</div>

<div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border);">
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Trener</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Narodowość</th>
                <th class="px-4 py-3 text-center text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Okresy</th>
                <th class="px-4 py-3 text-right text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($coaches as $coach)
            <tr style="border-bottom: 1px solid var(--border);" onmouseover="this.style.background='var(--surface-3)'" onmouseout="this.style.background=''">
                <td class="px-4 py-3 font-500 text-white">{{ $coach->full_name }}</td>
                <td class="px-4 py-3 text-sm" style="color: var(--text-muted);">{{ $coach->nationality ?? '–' }}</td>
                <td class="px-4 py-3 text-center text-sm text-white">{{ $coach->periods_count }}</td>
                <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('coaches.show', $coach) }}" class="text-xs" style="color: var(--text-muted);" target="_blank">Podgląd</a>
                        <a href="{{ route('admin.coaches.edit', $coach) }}" class="text-xs" style="color: var(--stal-blue);">Edytuj</a>
                        <form action="{{ route('admin.coaches.destroy', $coach) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-400" onclick="return confirm('Usuń trenera?')">Usuń</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-12 text-center text-sm" style="color: var(--text-muted);">Brak trenerów.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $coaches->links() }}</div>
@endsection


{{-- resources/views/admin/coaches/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Nowy trener')

@section('content')
<div class="mb-6"><a href="{{ route('admin.coaches.index') }}" class="text-sm" style="color: var(--text-muted);">← Trenerzy</a></div>

<form action="{{ route('admin.coaches.store') }}" method="POST">
    @csrf
    <div class="max-w-lg rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
        <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Nowy trener</h2>
        <div><label>Imię i nazwisko *</label><input type="text" name="full_name" value="{{ old('full_name') }}" class="form-input" required></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label>Data urodzenia</label><input type="date" name="birth_date" value="{{ old('birth_date') }}" class="form-input"></div>
            <div><label>Miejsce urodzenia</label><input type="text" name="birth_place" value="{{ old('birth_place') }}" class="form-input"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label>Narodowość</label><input type="text" name="nationality" value="{{ old('nationality') }}" class="form-input"></div>
            <div><label>Kod (ISO 3)</label><input type="text" name="nationality_code" value="{{ old('nationality_code') }}" class="form-input" maxlength="3" placeholder="POL"></div>
        </div>
        <div><label>Biografia</label><textarea name="biography" rows="4" class="form-input">{{ old('biography') }}</textarea></div>

        <div class="border-t pt-4" style="border-color: var(--border);">
            <h3 class="font-display font-700 text-white text-xs uppercase tracking-wider mb-3">Okres trenerski (opcjonalny)</h3>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label>Klub</label>
                    <select name="club_id" class="form-input">
                        <option value="">– brak –</option>
                        @foreach($clubs as $club)
                        <option value="{{ $club->id }}">{{ $club->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Rola</label>
                    <select name="role" class="form-input">
                        <option value="head_coach">Główny trener</option>
                        <option value="assistant">Asystent</option>
                        <option value="caretaker">Opiekun</option>
                        <option value="interim">Tymczasowy</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-3">
                <div><label>Od</label><input type="date" name="start_date" value="{{ old('start_date') }}" class="form-input"></div>
                <div><label>Do (puste = aktywny)</label><input type="date" name="end_date" value="{{ old('end_date') }}" class="form-input"></div>
            </div>
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="btn-primary">Utwórz trenera</button>
            <a href="{{ route('admin.coaches.index') }}" class="px-4 py-2 rounded text-sm" style="background: var(--surface-3); color: var(--text-muted); border: 1px solid var(--border);">Anuluj</a>
        </div>
    </div>
</form>
@endsection


{{-- resources/views/admin/coaches/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edytuj: ' . $coach->full_name)

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.coaches.index') }}" class="text-sm" style="color: var(--text-muted);">← Trenerzy</a>
    <a href="{{ route('coaches.show', $coach) }}" class="text-sm" style="color: var(--text-muted);" target="_blank">Podgląd →</a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <form action="{{ route('admin.coaches.update', $coach) }}" method="POST">
        @csrf @method('PUT')
        <div class="rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
            <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Dane trenera</h2>
            <div><label>Imię i nazwisko *</label><input type="text" name="full_name" value="{{ $coach->full_name }}" class="form-input" required></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label>Data urodzenia</label><input type="date" name="birth_date" value="{{ $coach->birth_date?->format('Y-m-d') }}" class="form-input"></div>
                <div><label>Miejsce urodzenia</label><input type="text" name="birth_place" value="{{ $coach->birth_place }}" class="form-input"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label>Narodowość</label><input type="text" name="nationality" value="{{ $coach->nationality }}" class="form-input"></div>
                <div><label>Kod (ISO 3)</label><input type="text" name="nationality_code" value="{{ $coach->nationality_code }}" class="form-input" maxlength="3"></div>
            </div>
            <div><label>Biografia</label><textarea name="biography" rows="4" class="form-input">{{ $coach->biography }}</textarea></div>
            <button type="submit" class="btn-primary">Zapisz zmiany</button>
        </div>
    </form>

    <div class="space-y-6">
        {{-- Add period --}}
        <div class="rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
            <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">+ Dodaj okres</h2>
            <form action="{{ route('admin.coaches.storePeriod', $coach) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label>Klub *</label>
                        <select name="club_id" class="form-input" required>
                            @foreach($clubs as $club)
                            <option value="{{ $club->id }}">{{ $club->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Rola *</label>
                        <select name="role" class="form-input" required>
                            <option value="head_coach">Główny trener</option>
                            <option value="assistant">Asystent</option>
                            <option value="caretaker">Opiekun</option>
                            <option value="interim">Tymczasowy</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label>Od *</label><input type="date" name="start_date" class="form-input" required></div>
                    <div><label>Do (puste = aktywny)</label><input type="date" name="end_date" class="form-input"></div>
                </div>
                <div><label>Uwagi</label><input type="text" name="notes" class="form-input"></div>
                <button type="submit" class="btn-primary">Dodaj okres</button>
            </form>
        </div>

        {{-- Existing periods --}}
        @if($coach->periods->count() > 0)
        <div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
            <div class="px-5 py-4 border-b font-display font-700 text-white text-sm" style="border-color: var(--border);">
                Okresy pracy ({{ $coach->periods->count() }})
            </div>
            <div class="divide-y" style="border-color: var(--border);">
                @foreach($coach->periods as $period)
                <div class="px-5 py-3 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-500 text-white">{{ $period->club->name }}</div>
                        <div class="text-xs mt-0.5" style="color: var(--text-muted);">
                            {{ $period->start_date->format('d.m.Y') }} –
                            {{ $period->end_date ? $period->end_date->format('d.m.Y') : 'obecnie' }}
                            · {{ $period->duration }}
                        </div>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded" style="background: var(--surface-3); color: var(--text-muted);">
                        {{ ucfirst(str_replace('_', ' ', $period->role)) }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
