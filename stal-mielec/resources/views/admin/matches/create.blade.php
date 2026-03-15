{{-- resources/views/admin/matches/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Nowy mecz')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.matches.index') }}" class="text-sm" style="color: var(--text-muted);">← Mecze</a>
</div>

<form action="{{ route('admin.matches.store') }}" method="POST">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Core info --}}
        <div class="rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
            <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Informacje podstawowe</h2>

            <div>
                <label>Sezon *</label>
                <select name="season_id" class="form-input" required>
                    <option value="">Wybierz sezon</option>
                    @foreach($seasons as $season)
                    <option value="{{ $season->id }}" {{ old('season_id') == $season->id ? 'selected' : '' }}>
                        {{ $season->competition->name }} {{ $season->season_name }}
                    </option>
                    @endforeach
                </select>
                @error('season_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label>Kolejka</label>
                <select name="round_id" class="form-input">
                    <option value="">– brak kolejki –</option>
                    @foreach($rounds as $round)
                    <option value="{{ $round->id }}" {{ old('round_id') == $round->id ? 'selected' : '' }}>
                        {{ $round->season->competition->name ?? '' }} – {{ $round->label }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label>Drużyna domowa *</label>
                    <select name="home_club_id" class="form-input" required>
                        <option value="">Wybierz klub</option>
                        @foreach($clubs as $club)
                        <option value="{{ $club->id }}" {{ old('home_club_id') == $club->id ? 'selected' : '' }}>
                            {{ $club->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('home_club_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label>Drużyna wyjazdowa *</label>
                    <select name="away_club_id" class="form-input" required>
                        <option value="">Wybierz klub</option>
                        @foreach($clubs as $club)
                        <option value="{{ $club->id }}" {{ old('away_club_id') == $club->id ? 'selected' : '' }}>
                            {{ $club->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('away_club_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label>Data i godzina</label>
                <input type="datetime-local" name="match_datetime" value="{{ old('match_datetime') }}" class="form-input">
            </div>

            <div>
                <label>Status *</label>
                <select name="status" class="form-input" required>
                    @foreach(['scheduled'=>'Zaplanowany','finished'=>'Zakończony','postponed'=>'Przełożony','cancelled'=>'Odwołany'] as $key => $label)
                    <option value="{{ $key }}" {{ old('status', 'scheduled') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Score + details --}}
        <div class="space-y-4">
            <div class="rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
                <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Wynik</h2>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label>Gole dom. (całość)</label>
                        <input type="number" name="home_score" min="0" value="{{ old('home_score') }}" class="form-input">
                    </div>
                    <div>
                        <label>Gole wyjazd. (całość)</label>
                        <input type="number" name="away_score" min="0" value="{{ old('away_score') }}" class="form-input">
                    </div>
                    <div>
                        <label>Gole dom. (1. połowa)</label>
                        <input type="number" name="home_score_ht" min="0" value="{{ old('home_score_ht') }}" class="form-input">
                    </div>
                    <div>
                        <label>Gole wyjazd. (1. połowa)</label>
                        <input type="number" name="away_score_ht" min="0" value="{{ old('away_score_ht') }}" class="form-input">
                    </div>
                </div>
            </div>

            <div class="rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
                <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Szczegóły</h2>
                <div>
                    <label>Stadion</label>
                    <input type="text" name="stadium" value="{{ old('stadium') }}" class="form-input">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label>Frekwencja</label>
                        <input type="number" name="attendance" min="0" value="{{ old('attendance') }}" class="form-input">
                    </div>
                    <div>
                        <label>Pogoda</label>
                        <input type="text" name="weather" value="{{ old('weather') }}" class="form-input">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label>Transmisja TV</label>
                        <input type="text" name="tv_broadcast" value="{{ old('tv_broadcast') }}" class="form-input">
                    </div>
                    <div>
                        <label>Sędzia</label>
                        <input type="text" name="referee" value="{{ old('referee') }}" class="form-input">
                    </div>
                </div>
                <div>
                    <label>Link do video (highlights)</label>
                    <input type="url" name="highlight_video_url" value="{{ old('highlight_video_url') }}" class="form-input" placeholder="https://...">
                </div>
                <div>
                    <label>Relacja z meczu</label>
                    <textarea name="match_report" rows="4" class="form-input">{{ old('match_report') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit" class="btn-primary">Zapisz mecz</button>
        <a href="{{ route('admin.matches.index') }}" class="px-4 py-2 rounded text-sm"
           style="background: var(--surface-2); color: var(--text-muted); border: 1px solid var(--border);">Anuluj</a>
    </div>
</form>

@endsection
