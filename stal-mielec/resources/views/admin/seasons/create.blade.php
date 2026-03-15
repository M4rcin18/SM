{{-- resources/views/admin/seasons/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Nowy sezon')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.seasons.index') }}" class="text-sm" style="color: var(--text-muted);">← Sezony</a>
</div>

<form action="{{ route('admin.seasons.store') }}" method="POST">
    @csrf
    <div class="max-w-lg rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
        <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Nowy sezon</h2>

        <div>
            <label>Rozgrywki *</label>
            <select name="competition_id" class="form-input" required>
                <option value="">Wybierz rozgrywki</option>
                @foreach($competitions as $comp)
                <option value="{{ $comp->id }}" {{ old('competition_id') == $comp->id ? 'selected' : '' }}>{{ $comp->name }}</option>
                @endforeach
            </select>
            @error('competition_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label>Nazwa sezonu *</label>
            <input type="text" name="season_name" value="{{ old('season_name') }}" class="form-input"
                   placeholder="np. 2023/24 lub 2024" required>
            @error('season_name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label>Rok rozpoczęcia *</label>
                <input type="number" name="start_year" value="{{ old('start_year', date('Y')) }}"
                       min="1939" max="2100" class="form-input" required>
            </div>
            <div>
                <label>Rok zakończenia *</label>
                <input type="number" name="end_year" value="{{ old('end_year', date('Y') + 1) }}"
                       min="1939" max="2100" class="form-input" required>
            </div>
        </div>

        <div>
            <label>Uwagi</label>
            <textarea name="notes" rows="3" class="form-input">{{ old('notes') }}</textarea>
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="btn-primary">Utwórz sezon</button>
            <a href="{{ route('admin.seasons.index') }}" class="px-4 py-2 rounded text-sm"
               style="background: var(--surface-3); color: var(--text-muted); border: 1px solid var(--border);">Anuluj</a>
        </div>
    </div>
</form>
@endsection


{{-- resources/views/admin/seasons/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edytuj sezon: ' . $season->season_name)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.seasons.index') }}" class="text-sm" style="color: var(--text-muted);">← Sezony</a>
</div>

<form action="{{ route('admin.seasons.update', $season) }}" method="POST">
    @csrf @method('PUT')
    <div class="max-w-lg rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
        <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Edytuj sezon</h2>

        <div>
            <label>Rozgrywki *</label>
            <select name="competition_id" class="form-input" required>
                @foreach($competitions as $comp)
                <option value="{{ $comp->id }}" {{ $season->competition_id == $comp->id ? 'selected' : '' }}>{{ $comp->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Nazwa sezonu *</label>
            <input type="text" name="season_name" value="{{ $season->season_name }}" class="form-input" required>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label>Rok rozpoczęcia *</label>
                <input type="number" name="start_year" value="{{ $season->start_year }}" min="1939" max="2100" class="form-input" required>
            </div>
            <div>
                <label>Rok zakończenia *</label>
                <input type="number" name="end_year" value="{{ $season->end_year }}" min="1939" max="2100" class="form-input" required>
            </div>
        </div>

        <div>
            <label>Uwagi</label>
            <textarea name="notes" rows="3" class="form-input">{{ $season->notes }}</textarea>
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="btn-primary">Zapisz zmiany</button>
            <a href="{{ route('admin.seasons.index') }}" class="px-4 py-2 rounded text-sm"
               style="background: var(--surface-3); color: var(--text-muted); border: 1px solid var(--border);">Anuluj</a>
        </div>
    </div>
</form>
@endsection
