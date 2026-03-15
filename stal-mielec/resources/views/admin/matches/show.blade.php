{{-- resources/views/admin/matches/show.blade.php --}}
@extends('layouts.admin')
@section('title', $match->homeClub->name . ' vs ' . $match->awayClub->name)

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.matches.index') }}" class="text-sm" style="color: var(--text-muted);">← Mecze</a>
    <a href="{{ route('admin.matches.edit', $match) }}" class="btn-primary">Edytuj mecz</a>
    <a href="{{ route('matches.show', $match) }}" class="text-sm" style="color: var(--text-muted);" target="_blank">
        Podgląd →
    </a>
</div>

{{-- Score header --}}
<div class="rounded-lg p-6 mb-6" style="background: var(--surface-2); border: 1px solid var(--border);">
    <div class="text-center">
        <div class="text-sm mb-2" style="color: var(--text-muted);">
            {{ $match->season->competition->name }} · {{ $match->round?->label ?? '–' }}
        </div>
        <div class="font-display font-900 text-4xl text-white">
            {{ $match->homeClub->name }}
            @if($match->is_finished)
            <span class="mx-4" style="color: var(--stal-blue);">{{ $match->home_score }} – {{ $match->away_score }}</span>
            @else
            <span class="mx-4" style="color: var(--text-muted);">vs</span>
            @endif
            {{ $match->awayClub->name }}
        </div>
        <div class="text-sm mt-2" style="color: var(--text-muted);">
            {{ $match->match_datetime?->format('d.m.Y H:i') ?? 'Data nieznana' }} · {{ $match->stadium ?? '' }}
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

    {{-- Add Event --}}
    <div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
        <div class="px-5 py-4 border-b font-display font-700 text-white" style="border-color: var(--border);">
            + Dodaj zdarzenie
        </div>
        <form action="{{ route('admin.matches.events.store', $match) }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label>Zawodnik</label>
                    <select name="player_id" class="form-input">
                        <option value="">– brak –</option>
                        @foreach($players as $player)
                        <option value="{{ $player->id }}">{{ $player->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Klub *</label>
                    <select name="club_id" class="form-input" required>
                        <option value="{{ $match->home_club_id }}">{{ $match->homeClub->name }}</option>
                        <option value="{{ $match->away_club_id }}">{{ $match->awayClub->name }}</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label>Typ zdarzenia *</label>
                    <select name="event_type" class="form-input" required>
                        @foreach(\App\Models\MatchEvent::EVENT_TYPES as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Minuta *</label>
                    <input type="number" name="minute" min="1" max="120" class="form-input" required>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label>Minuta extra</label>
                    <input type="number" name="minute_extra" min="1" max="30" class="form-input">
                </div>
                <div>
                    <label>Powiązany zawodnik</label>
                    <select name="related_player_id" class="form-input">
                        <option value="">– brak –</option>
                        @foreach($players as $player)
                        <option value="{{ $player->id }}">{{ $player->full_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="btn-primary">Dodaj zdarzenie</button>
        </form>
    </div>

    {{-- Add Player to Lineup --}}
    <div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
        <div class="px-5 py-4 border-b font-display font-700 text-white" style="border-color: var(--border);">
            + Dodaj zawodnika do składu
        </div>
        <form action="{{ route('admin.matches.players.store', $match) }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label>Zawodnik *</label>
                    <select name="player_id" class="form-input" required>
                        @foreach($players as $player)
                        <option value="{{ $player->id }}">{{ $player->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Klub *</label>
                    <select name="club_id" class="form-input" required>
                        <option value="{{ $match->home_club_id }}">{{ $match->homeClub->name }}</option>
                        <option value="{{ $match->away_club_id }}">{{ $match->awayClub->name }}</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label>Pozycja</label>
                    <select name="position" class="form-input">
                        <option value="">–</option>
                        @foreach(\App\Models\Player::POSITIONS as $key => $label)
                        <option value="{{ $key }}">{{ $key }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Nr koszulki</label>
                    <input type="number" name="shirt_number" min="1" max="99" class="form-input">
                </div>
                <div>
                    <label>Minuty</label>
                    <input type="number" name="minutes_played" min="0" max="120" value="90" class="form-input">
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_starting" id="is_starting" value="1" checked
                       style="accent-color: var(--stal-blue);">
                <label for="is_starting" class="mb-0 normal-case text-sm" style="color: var(--text);">Skład podstawowy</label>
            </div>
            <button type="submit" class="btn-primary">Dodaj do składu</button>
        </form>
    </div>

    {{-- Events list --}}
    <div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
        <div class="px-5 py-4 border-b font-display font-700 text-white" style="border-color: var(--border);">
            Zdarzenia ({{ $match->events->count() }})
        </div>
        <div class="divide-y max-h-96 overflow-y-auto" style="border-color: var(--border);">
            @forelse($match->events->sortBy('minute') as $event)
            <div class="px-5 py-3 flex items-center gap-3">
                <span class="font-display font-700 text-sm w-8 flex-shrink-0" style="color: var(--text-muted);">{{ $event->minute_label }}</span>
                <span class="text-xs px-1.5 py-0.5 rounded" style="background: var(--surface-3); color: var(--text-muted);">{{ $event->label }}</span>
                <span class="text-sm text-white flex-1">{{ $event->player?->full_name ?? '–' }}</span>
                <span class="text-xs" style="color: var(--text-muted);">{{ $event->club->name }}</span>
                <form action="{{ route('admin.matches.events.destroy', [$match, $event]) }}" method="POST" class="ml-2">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-red-400 hover:text-red-300"
                            onclick="return confirm('Usuń zdarzenie?')">✕</button>
                </form>
            </div>
            @empty
            <div class="px-5 py-6 text-center text-sm" style="color: var(--text-muted);">Brak zdarzeń.</div>
            @endforelse
        </div>
    </div>

    {{-- Lineup list --}}
    <div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
        <div class="px-5 py-4 border-b font-display font-700 text-white" style="border-color: var(--border);">
            Skład ({{ $match->players->count() }} zawodników)
        </div>
        <div class="divide-y max-h-96 overflow-y-auto" style="border-color: var(--border);">
            @forelse($match->players->sortByDesc('is_starting')->sortBy('shirt_number') as $mp)
            <div class="px-5 py-2.5 flex items-center gap-3">
                <span class="w-6 text-right text-xs font-display font-700" style="color: var(--text-muted);">{{ $mp->shirt_number ?? '–' }}</span>
                <span class="text-xs px-1 rounded flex-shrink-0"
                      style="background: {{ $mp->is_starting ? 'rgba(0,61,165,0.3)' : 'var(--surface-3)' }}; color: {{ $mp->is_starting ? '#60a5fa' : 'var(--text-muted)' }}">
                    {{ $mp->is_starting ? 'XI' : 'B' }}
                </span>
                <span class="text-sm text-white flex-1 truncate">{{ $mp->player->full_name }}</span>
                <span class="text-xs" style="color: var(--text-muted);">{{ $mp->club->name }}</span>
                <span class="text-xs" style="color: var(--text-muted);">{{ $mp->minutes_played }}'</span>
            </div>
            @empty
            <div class="px-5 py-6 text-center text-sm" style="color: var(--text-muted);">Brak składu.</div>
            @endforelse
        </div>
    </div>
</div>

@endsection
