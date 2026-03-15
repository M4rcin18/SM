{{-- resources/views/admin/coaches/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Nowy trener')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.coaches.index') }}" class="text-sm" style="color: var(--text-muted);">← Trenerzy</a>
</div>

<form action="{{ route('admin.coaches.store') }}" method="POST">
    @csrf
    <div class="max-w-lg rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
        <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Nowy trener</h2>

        <div>
            <label>Imię i nazwisko *</label>
            <input type="text" name="full_name" value="{{ old('full_name') }}"
                   class="form-input" required>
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
                <input type="text" name="nationality_code" value="{{ old('nationality_code') }}"
                       class="form-input" maxlength="3" placeholder="POL">
            </div>
        </div>

        <div>
            <label>Biografia</label>
            <textarea name="biography" rows="4" class="form-input">{{ old('biography') }}</textarea>
        </div>

        {{-- Optional: add first coaching period immediately --}}
        <div class="border-t pt-4" style="border-color: var(--border);">
            <h3 class="font-display font-700 text-white text-xs uppercase tracking-wider mb-3">
                Pierwszy okres pracy (opcjonalny)
            </h3>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label>Klub</label>
                    <select name="club_id" class="form-input">
                        <option value="">— nie dodawaj teraz —</option>
                        @foreach($clubs as $club)
                        <option value="{{ $club->id }}" {{ old('club_id') == $club->id ? 'selected' : '' }}>
                            {{ $club->name }}
                        </option>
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
                <div>
                    <label>Data rozpoczęcia</label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" class="form-input">
                </div>
                <div>
                    <label>Data zakończenia (puste = aktywny)</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" class="form-input">
                </div>
            </div>
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="btn-primary">Utwórz trenera</button>
            <a href="{{ route('admin.coaches.index') }}"
               class="px-4 py-2 rounded text-sm"
               style="background: var(--surface-3); color: var(--text-muted); border: 1px solid var(--border);">
                Anuluj
            </a>
        </div>
    </div>
</form>
@endsection
