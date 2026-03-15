{{-- resources/views/admin/competitions/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edytuj: ' . $competition->name)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.competitions.index') }}" class="text-sm" style="color: var(--text-muted);">← Rozgrywki</a>
</div>

<form action="{{ route('admin.competitions.update', $competition) }}" method="POST">
    @csrf @method('PUT')
    <div class="max-w-lg rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
        <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Edytuj rozgrywki</h2>

        <div>
            <label>Nazwa *</label>
            <input type="text" name="name" value="{{ old('name', $competition->name) }}"
                   class="form-input" required>
            @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label>Skrót (maks. 20 znaków)</label>
            <input type="text" name="short_name"
                   value="{{ old('short_name', $competition->short_name) }}"
                   class="form-input" maxlength="20">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label>Kraj *</label>
                <input type="text" name="country"
                       value="{{ old('country', $competition->country) }}"
                       class="form-input" required>
            </div>
            <div>
                <label>Typ *</label>
                <select name="type" class="form-input" required>
                    @foreach(['league' => 'Liga', 'cup' => 'Puchar', 'supercup' => 'Superpuchar', 'friendly' => 'Towarzyski', 'playoff' => 'Playoff'] as $key => $label)
                    <option value="{{ $key }}" {{ old('type', $competition->type) === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label>Poziom ligowy (1 = najwyższy)</label>
            <input type="number" name="level"
                   value="{{ old('level', $competition->level) }}"
                   min="1" max="10" class="form-input">
        </div>

        <div>
            <label>Opis</label>
            <textarea name="description" rows="3" class="form-input">{{ old('description', $competition->description) }}</textarea>
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="btn-primary">Zapisz zmiany</button>
            <a href="{{ route('admin.competitions.index') }}"
               class="px-4 py-2 rounded text-sm"
               style="background: var(--surface-3); color: var(--text-muted); border: 1px solid var(--border);">
                Anuluj
            </a>
        </div>
    </div>
</form>
@endsection
