{{-- resources/views/admin/clubs/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edytuj: ' . $club->name)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.clubs.index') }}" class="text-sm" style="color: var(--text-muted);">← Kluby</a>
</div>

<form action="{{ route('admin.clubs.update', $club) }}" method="POST">
    @csrf @method('PUT')
    <div class="max-w-lg rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
        <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">
            Edytuj: {{ $club->name }}
        </h2>

        <div>
            <label>Nazwa *</label>
            <input type="text" name="name" value="{{ old('name', $club->name) }}"
                   class="form-input" required>
            @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label>Skrót</label>
                <input type="text" name="short_name"
                       value="{{ old('short_name', $club->short_name) }}"
                       class="form-input" maxlength="10">
            </div>
            <div>
                <label>Miasto *</label>
                <input type="text" name="city" value="{{ old('city', $club->city) }}"
                       class="form-input" required>
            </div>
        </div>

        <div>
            <label>Stadion</label>
            <input type="text" name="stadium"
                   value="{{ old('stadium', $club->stadium) }}" class="form-input">
        </div>

        <div>
            <label>Adres stadionu</label>
            <input type="text" name="stadium_address"
                   value="{{ old('stadium_address', $club->stadium_address) }}" class="form-input">
        </div>

        <div class="grid grid-cols-3 gap-3">
            <div>
                <label>Rok założenia</label>
                <input type="number" name="founded_year"
                       value="{{ old('founded_year', $club->founded_year) }}"
                       min="1800" max="2100" class="form-input">
            </div>
            <div>
                <label>Kolor główny</label>
                <input type="color" name="primary_color"
                       value="{{ old('primary_color', $club->primary_color ?? '#003DA5') }}"
                       class="form-input" style="height: 40px; padding: 4px;">
            </div>
            <div>
                <label>Kolor drugoplanowy</label>
                <input type="color" name="secondary_color"
                       value="{{ old('secondary_color', $club->secondary_color ?? '#FFFFFF') }}"
                       class="form-input" style="height: 40px; padding: 4px;">
            </div>
        </div>

        <div>
            <label>Opis</label>
            <textarea name="description" rows="3" class="form-input">{{ old('description', $club->description) }}</textarea>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_main_club" id="is_main_club" value="1"
                   {{ old('is_main_club', $club->is_main_club) ? 'checked' : '' }}
                   style="accent-color: var(--gold);">
            <label for="is_main_club" class="mb-0 normal-case text-sm" style="color: var(--text);">
                Główny klub (Stal Mielec)
            </label>
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="btn-primary">Zapisz zmiany</button>
            <a href="{{ route('admin.clubs.index') }}"
               class="px-4 py-2 rounded text-sm"
               style="background: var(--surface-3); color: var(--text-muted); border: 1px solid var(--border);">
                Anuluj
            </a>
        </div>
    </div>
</form>
@endsection
