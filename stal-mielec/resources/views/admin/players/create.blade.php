{{-- resources/views/admin/players/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Nowy zawodnik')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.players.index') }}" class="text-sm" style="color: var(--text-muted);">← Zawodnicy</a>
</div>

<form action="{{ route('admin.players.store') }}" method="POST">
    @csrf
    <div class="max-w-2xl rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
        <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider mb-2">Dane zawodnika</h2>

        <div>
            <label>Imię i nazwisko *</label>
            <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-input" required>
            @error('full_name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label>Data urodzenia</label>
                <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="form-input">
            </div>
            <div>
                <label>Miejsce urodzenia</label>
                <input type="text" name="birth_place" value="{{ old('birth_place') }}" class="form-input">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label>Narodowość</label>
                <input type="text" name="nationality" value="{{ old('nationality') }}" class="form-input">
            </div>
            <div>
                <label>Kod (ISO 3)</label>
                <input type="text" name="nationality_code" value="{{ old('nationality_code') }}" class="form-input" maxlength="3" placeholder="POL">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3">
            <div>
                <label>Pozycja</label>
                <select name="position" class="form-input">
                    <option value="">–</option>
                    @foreach($positions as $key => $label)
                    <option value="{{ $key }}" {{ old('position') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Nr koszulki</label>
                <input type="number" name="shirt_number" min="1" max="99" value="{{ old('shirt_number') }}" class="form-input">
            </div>
            <div>
                <label>Wzrost (cm)</label>
                <input type="number" name="height" min="140" max="220" value="{{ old('height') }}" class="form-input">
            </div>
        </div>

        <div>
            <label>Status w klubie *</label>
            <select name="status_in_club" class="form-input" required>
                @foreach($statuses as $key => $label)
                <option value="{{ $key }}" {{ old('status_in_club', 'inactive') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Biografia</label>
            <textarea name="biography" rows="4" class="form-input">{{ old('biography') }}</textarea>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_stal_mielec_legend" id="legend" value="1"
                   {{ old('is_stal_mielec_legend') ? 'checked' : '' }}
                   style="accent-color: var(--gold);">
            <label for="legend" class="mb-0 normal-case text-sm" style="color: var(--text);">Legenda Stal Mielec</label>
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="btn-primary">Utwórz zawodnika</button>
            <a href="{{ route('admin.players.index') }}" class="px-4 py-2 rounded text-sm"
               style="background: var(--surface-3); color: var(--text-muted); border: 1px solid var(--border);">Anuluj</a>
        </div>
    </div>
</form>
@endsection
