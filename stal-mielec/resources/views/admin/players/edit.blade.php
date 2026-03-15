{{-- resources/views/admin/players/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edytuj: ' . $player->full_name)

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.players.index') }}" class="text-sm" style="color: var(--text-muted);">← Zawodnicy</a>
    <a href="{{ route('players.show', $player) }}" class="text-sm" style="color: var(--text-muted);" target="_blank">Podgląd →</a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

    {{-- Player form --}}
    <div>
        <form action="{{ route('admin.players.update', $player) }}" method="POST">
            @csrf @method('PUT')
            <div class="rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
                <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider mb-4">Dane osobowe</h2>

                <div>
                    <label>Imię i nazwisko *</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $player->full_name) }}" class="form-input" required>
                    @error('full_name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label>Data urodzenia</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $player->birth_date?->format('Y-m-d')) }}" class="form-input">
                    </div>
                    <div>
                        <label>Miejsce urodzenia</label>
                        <input type="text" name="birth_place" value="{{ old('birth_place', $player->birth_place) }}" class="form-input">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label>Narodowość</label>
                        <input type="text" name="nationality" value="{{ old('nationality', $player->nationality) }}" class="form-input">
                    </div>
                    <div>
                        <label>Kod narodowości (ISO 3)</label>
                        <input type="text" name="nationality_code" value="{{ old('nationality_code', $player->nationality_code) }}" class="form-input" maxlength="3" placeholder="POL">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label>Pozycja</label>
                        <select name="position" class="form-input">
                            <option value="">–</option>
                            @foreach($positions as $key => $label)
                            <option value="{{ $key }}" {{ old('position', $player->position) === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Nr koszulki</label>
                        <input type="number" name="shirt_number" min="1" max="99" value="{{ old('shirt_number', $player->shirt_number) }}" class="form-input">
                    </div>
                    <div>
                        <label>Wzrost (cm)</label>
                        <input type="number" name="height" min="140" max="220" value="{{ old('height', $player->height) }}" class="form-input">
                    </div>
                </div>

                <div>
                    <label>Status w klubie *</label>
                    <select name="status_in_club" class="form-input" required>
                        @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" {{ old('status_in_club', $player->status_in_club) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Biografia</label>
                    <textarea name="biography" rows="4" class="form-input">{{ old('biography', $player->biography) }}</textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_stal_mielec_legend" id="legend" value="1"
                           {{ old('is_stal_mielec_legend', $player->is_stal_mielec_legend) ? 'checked' : '' }}
                           style="accent-color: var(--gold);">
                    <label for="legend" class="mb-0 normal-case text-sm" style="color: var(--text);">Legenda Stal Mielec</label>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary">Zapisz zmiany</button>
                </div>
            </div>
        </form>
    </div>

    {{-- Transfer history + add --}}
    <div class="space-y-6">

        {{-- Add transfer --}}
        <div class="rounded-lg p-6" style="background: var(--surface-2); border: 1px solid var(--border);">
            <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider mb-4">+ Dodaj transfer</h2>
            <form action="{{ route('admin.players.transfers.store', $player) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label>Z klubu</label>
                        <select name="from_club_id" class="form-input">
                            <option value="">– brak –</option>
                            @foreach($clubs as $club)
                            <option value="{{ $club->id }}">{{ $club->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Do klubu</label>
                        <select name="to_club_id" class="form-input">
                            <option value="">– brak –</option>
                            @foreach($clubs as $club)
                            <option value="{{ $club->id }}">{{ $club->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label>Typ transferu *</label>
                        <select name="transfer_type" class="form-input" required>
                            @foreach(\App\Models\PlayerTransfer::TYPES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Data transferu *</label>
                        <input type="date" name="transfer_date" class="form-input" required>
                    </div>
                </div>
                <div>
                    <label>Kwota transferu (EUR)</label>
                    <input type="number" name="transfer_fee" min="0" step="1000" class="form-input" placeholder="0 = darmowy/nieujawniony">
                </div>
                <div>
                    <label>Uwagi</label>
                    <input type="text" name="notes" class="form-input">
                </div>
                <button type="submit" class="btn-primary">Dodaj transfer</button>
            </form>
        </div>

        {{-- Transfer list --}}
        @if($player->transfers->count() > 0)
        <div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
            <div class="px-5 py-4 border-b font-display font-700 text-white text-sm" style="border-color: var(--border);">
                Historia transferów ({{ $player->transfers->count() }})
            </div>
            <div class="divide-y" style="border-color: var(--border);">
                @foreach($player->transfers->sortByDesc('transfer_date') as $transfer)
                <div class="px-5 py-3 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-600 text-white">{{ $transfer->transfer_date->format('d.m.Y') }}</div>
                        <div class="text-xs mt-0.5" style="color: var(--text-muted);">
                            {{ $transfer->fromClub?->name ?? '–' }} → {{ $transfer->toClub?->name ?? '–' }}
                        </div>
                        <div class="text-xs" style="color: var(--gold);">{{ $transfer->formatted_fee }}</div>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded" style="background: var(--surface-3); color: var(--text-muted);">
                        {{ $transfer->transfer_type_label }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
