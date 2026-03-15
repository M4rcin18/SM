{{-- resources/views/admin/matches/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edytuj mecz')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.matches.show', $match) }}" class="text-sm" style="color: var(--text-muted);">← Zarządzaj meczem</a>
</div>

<form action="{{ route('admin.matches.update', $match) }}" method="POST">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
            <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Informacje podstawowe</h2>

            <div>
                <label>Sezon *</label>
                <select name="season_id" class="form-input" required>
                    @foreach($seasons as $season)
                    <option value="{{ $season->id }}" {{ $match->season_id == $season->id ? 'selected' : '' }}>
                        {{ $season->competition->name }} {{ $season->season_name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Kolejka</label>
                <select name="round_id" class="form-input">
                    <option value="">– brak –</option>
                    @foreach($rounds as $round)
                    <option value="{{ $round->id }}" {{ $match->round_id == $round->id ? 'selected' : '' }}>
                        {{ $round->label }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label>Drużyna domowa *</label>
                    <select name="home_club_id" class="form-input" required>
                        @foreach($clubs as $club)
                        <option value="{{ $club->id }}" {{ $match->home_club_id == $club->id ? 'selected' : '' }}>
                            {{ $club->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Drużyna wyjazdowa *</label>
                    <select name="away_club_id" class="form-input" required>
                        @foreach($clubs as $club)
                        <option value="{{ $club->id }}" {{ $match->away_club_id == $club->id ? 'selected' : '' }}>
                            {{ $club->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label>Data i godzina</label>
                <input type="datetime-local" name="match_datetime"
                       value="{{ $match->match_datetime?->format('Y-m-d\TH:i') }}"
                       class="form-input">
            </div>

            <div>
                <label>Status *</label>
                <select name="status" class="form-input" required>
                    @foreach(['scheduled'=>'Zaplanowany','finished'=>'Zakończony','in_progress'=>'W trakcie','postponed'=>'Przełożony','cancelled'=>'Odwołany','abandoned'=>'Przerwany'] as $key => $lbl)
                    <option value="{{ $key }}" {{ $match->status === $key ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="space-y-4">
            <div class="rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
                <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Wynik</h2>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label>Gole dom. (całość)</label>
                        <input type="number" name="home_score" min="0" value="{{ $match->home_score }}" class="form-input">
                    </div>
                    <div>
                        <label>Gole wyjazd. (całość)</label>
                        <input type="number" name="away_score" min="0" value="{{ $match->away_score }}" class="form-input">
                    </div>
                    <div>
                        <label>Gole dom. (1. poł.)</label>
                        <input type="number" name="home_score_ht" min="0" value="{{ $match->home_score_ht }}" class="form-input">
                    </div>
                    <div>
                        <label>Gole wyjazd. (1. poł.)</label>
                        <input type="number" name="away_score_ht" min="0" value="{{ $match->away_score_ht }}" class="form-input">
                    </div>
                </div>
            </div>

            <div class="rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
                <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Szczegóły</h2>
                <div>
                    <label>Stadion</label>
                    <input type="text" name="stadium" value="{{ $match->stadium }}" class="form-input">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label>Frekwencja</label>
                        <input type="number" name="attendance" min="0" value="{{ $match->attendance }}" class="form-input">
                    </div>
                    <div>
                        <label>Sędzia</label>
                        <input type="text" name="referee" value="{{ $match->referee }}" class="form-input">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label>Pogoda</label>
                        <input type="text" name="weather" value="{{ $match->weather }}" class="form-input">
                    </div>
                    <div>
                        <label>Transmisja TV</label>
                        <input type="text" name="tv_broadcast" value="{{ $match->tv_broadcast }}" class="form-input">
                    </div>
                </div>
                <div>
                    <label>Link video</label>
                    <input type="url" name="highlight_video_url" value="{{ $match->highlight_video_url }}" class="form-input">
                </div>
                <div>
                    <label>Relacja</label>
                    <textarea name="match_report" rows="4" class="form-input">{{ $match->match_report }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit" class="btn-primary">Zapisz zmiany</button>
        <a href="{{ route('admin.matches.show', $match) }}" class="px-4 py-2 rounded text-sm"
           style="background: var(--surface-2); color: var(--text-muted); border: 1px solid var(--border);">Anuluj</a>
    </div>
</form>
@endsection
