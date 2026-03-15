{{-- resources/views/admin/coaches/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edytuj: ' . $coach->full_name)

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.coaches.index') }}" class="text-sm" style="color: var(--text-muted);">← Trenerzy</a>
    <a href="{{ route('coaches.show', $coach) }}" class="text-sm" style="color: var(--text-muted);" target="_blank">
        Podgląd →
    </a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

    {{-- Left: Coach data --}}
    <form action="{{ route('admin.coaches.update', $coach) }}" method="POST">
        @csrf @method('PUT')
        <div class="rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
            <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Dane trenera</h2>

            <div>
                <label>Imię i nazwisko *</label>
                <input type="text" name="full_name" value="{{ old('full_name', $coach->full_name) }}"
                       class="form-input" required>
                @error('full_name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label>Data urodzenia</label>
                    <input type="date" name="birth_date"
                           value="{{ old('birth_date', $coach->birth_date?->format('Y-m-d')) }}"
                           class="form-input">
                </div>
                <div>
                    <label>Miejsce urodzenia</label>
                    <input type="text" name="birth_place"
                           value="{{ old('birth_place', $coach->birth_place) }}"
                           class="form-input">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label>Narodowość</label>
                    <input type="text" name="nationality"
                           value="{{ old('nationality', $coach->nationality) }}"
                           class="form-input">
                </div>
                <div>
                    <label>Kod (ISO 3)</label>
                    <input type="text" name="nationality_code"
                           value="{{ old('nationality_code', $coach->nationality_code) }}"
                           class="form-input" maxlength="3" placeholder="POL">
                </div>
            </div>

            <div>
                <label>Biografia</label>
                <textarea name="biography" rows="5" class="form-input">{{ old('biography', $coach->biography) }}</textarea>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-primary">Zapisz zmiany</button>
            </div>
        </div>
    </form>

    {{-- Right: Periods management --}}
    <div class="space-y-6">

        {{-- Add period --}}
        <div class="rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
            <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">
                + Dodaj okres pracy
            </h2>
            <form action="{{ route('admin.coaches.storePeriod', $coach) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label>Klub *</label>
                        <select name="club_id" class="form-input" required>
                            <option value="">— wybierz —</option>
                            @foreach($clubs as $club)
                            <option value="{{ $club->id }}">{{ $club->name }}</option>
                            @endforeach
                        </select>
                        @error('club_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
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
                    <div>
                        <label>Data rozpoczęcia *</label>
                        <input type="date" name="start_date" class="form-input" required>
                        @error('start_date')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label>Data zakończenia (puste = aktywny)</label>
                        <input type="date" name="end_date" class="form-input">
                    </div>
                </div>
                <div>
                    <label>Uwagi</label>
                    <input type="text" name="notes" class="form-input" placeholder="Opcjonalne...">
                </div>
                <button type="submit" class="btn-primary">Dodaj okres</button>
            </form>
        </div>

        {{-- Existing periods --}}
        @if($coach->periods->count() > 0)
        <div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
            <div class="px-5 py-4 border-b font-display font-700 text-white text-sm"
                 style="border-color: var(--border);">
                Historia okresów ({{ $coach->periods->count() }})
            </div>
            <div class="divide-y" style="border-color: var(--border);">
                @foreach($coach->periods as $period)
                <div class="px-5 py-4 flex items-start justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <div class="font-500 text-white text-sm">{{ $period->club->name }}</div>
                        <div class="text-xs mt-1" style="color: var(--text-muted);">
                            {{ $period->start_date->format('d.m.Y') }} –
                            {{ $period->end_date ? $period->end_date->format('d.m.Y') : 'obecnie' }}
                            <span class="mx-1" style="color: var(--border);">·</span>
                            {{ $period->duration }}
                        </div>
                        @if($period->notes)
                        <div class="text-xs mt-1" style="color: var(--text-muted);">{{ $period->notes }}</div>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <span class="text-xs px-2 py-0.5 rounded"
                              style="background: var(--surface-3); color: var(--text-muted);">
                            {{ ucfirst(str_replace('_', ' ', $period->role)) }}
                        </span>
                        @if($period->is_active)
                        <span class="text-xs px-2 py-0.5 rounded font-600"
                              style="background: rgba(22,163,74,.15); color: #4ade80;">
                            Aktywny
                        </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
