{{-- resources/views/admin/clubs/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Kluby')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="text-sm" style="color: var(--text-muted);">{{ $clubs->total() }} klubów</div>
    <a href="{{ route('admin.clubs.create') }}" class="btn-primary">+ Nowy klub</a>
</div>

<div class="rounded-lg overflow-hidden" style="background: var(--surface-2); border: 1px solid var(--border);">
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border);">
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Klub</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Miasto</th>
                <th class="px-4 py-3 text-left text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Stadion</th>
                <th class="px-4 py-3 text-center text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Założony</th>
                <th class="px-4 py-3 text-right text-xs font-display font-700 uppercase tracking-wider" style="color: var(--text-muted);">Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clubs as $club)
            <tr style="border-bottom: 1px solid var(--border);" onmouseover="this.style.background='var(--surface-3)'" onmouseout="this.style.background=''">
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        @if($club->primary_color)
                        <div class="w-3 h-3 rounded-full" style="background: {{ $club->primary_color }};"></div>
                        @endif
                        <span class="font-500 text-white">{{ $club->name }}</span>
                        @if($club->is_main_club)
                        <span class="text-xs px-1.5 py-0.5 rounded" style="background: rgba(201,168,76,0.15); color: var(--gold);">Główny</span>
                        @endif
                    </div>
                </td>
                <td class="px-4 py-3 text-sm" style="color: var(--text-muted);">{{ $club->city }}</td>
                <td class="px-4 py-3 text-sm" style="color: var(--text-muted);">{{ Str::limit($club->stadium ?? '–', 35) }}</td>
                <td class="px-4 py-3 text-center text-sm" style="color: var(--text-muted);">{{ $club->founded_year ?? '–' }}</td>
                <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.clubs.edit', $club) }}" class="text-xs" style="color: var(--stal-blue);">Edytuj</a>
                        <form action="{{ route('admin.clubs.destroy', $club) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-400" onclick="return confirm('Usuń klub?')">Usuń</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-12 text-center text-sm" style="color: var(--text-muted);">Brak klubów.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $clubs->links() }}</div>
@endsection


{{-- resources/views/admin/clubs/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Nowy klub')

@section('content')
<div class="mb-6"><a href="{{ route('admin.clubs.index') }}" class="text-sm" style="color: var(--text-muted);">← Kluby</a></div>

<form action="{{ route('admin.clubs.store') }}" method="POST">
    @csrf
    <div class="max-w-lg rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
        <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Nowy klub</h2>
        <div><label>Nazwa *</label><input type="text" name="name" value="{{ old('name') }}" class="form-input" required></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label>Skrót (maks. 10 znaków)</label><input type="text" name="short_name" value="{{ old('short_name') }}" class="form-input" maxlength="10"></div>
            <div><label>Miasto *</label><input type="text" name="city" value="{{ old('city') }}" class="form-input" required></div>
        </div>
        <div><label>Stadion</label><input type="text" name="stadium" value="{{ old('stadium') }}" class="form-input"></div>
        <div><label>Adres stadionu</label><input type="text" name="stadium_address" value="{{ old('stadium_address') }}" class="form-input"></div>
        <div class="grid grid-cols-3 gap-3">
            <div><label>Rok założenia</label><input type="number" name="founded_year" value="{{ old('founded_year') }}" min="1800" max="2100" class="form-input"></div>
            <div><label>Kolor główny</label><input type="color" name="primary_color" value="{{ old('primary_color', '#003DA5') }}" class="form-input h-10"></div>
            <div><label>Kolor drugoplanowy</label><input type="color" name="secondary_color" value="{{ old('secondary_color', '#FFFFFF') }}" class="form-input h-10"></div>
        </div>
        <div><label>Opis</label><textarea name="description" rows="3" class="form-input">{{ old('description') }}</textarea></div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_main_club" id="is_main" value="1" {{ old('is_main_club') ? 'checked' : '' }} style="accent-color: var(--gold);">
            <label for="is_main" class="mb-0 normal-case text-sm" style="color: var(--text);">Główny klub (Stal Mielec)</label>
        </div>
        <div class="pt-2 flex gap-3">
            <button type="submit" class="btn-primary">Utwórz klub</button>
            <a href="{{ route('admin.clubs.index') }}" class="px-4 py-2 rounded text-sm" style="background: var(--surface-3); color: var(--text-muted); border: 1px solid var(--border);">Anuluj</a>
        </div>
    </div>
</form>
@endsection


{{-- resources/views/admin/clubs/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edytuj: ' . $club->name)

@section('content')
<div class="mb-6"><a href="{{ route('admin.clubs.index') }}" class="text-sm" style="color: var(--text-muted);">← Kluby</a></div>

<form action="{{ route('admin.clubs.update', $club) }}" method="POST">
    @csrf @method('PUT')
    <div class="max-w-lg rounded-lg p-6 space-y-4" style="background: var(--surface-2); border: 1px solid var(--border);">
        <h2 class="font-display font-700 text-white text-sm uppercase tracking-wider">Edytuj: {{ $club->name }}</h2>
        <div><label>Nazwa *</label><input type="text" name="name" value="{{ $club->name }}" class="form-input" required></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label>Skrót</label><input type="text" name="short_name" value="{{ $club->short_name }}" class="form-input" maxlength="10"></div>
            <div><label>Miasto *</label><input type="text" name="city" value="{{ $club->city }}" class="form-input" required></div>
        </div>
        <div><label>Stadion</label><input type="text" name="stadium" value="{{ $club->stadium }}" class="form-input"></div>
        <div><label>Adres stadionu</label><input type="text" name="stadium_address" value="{{ $club->stadium_address }}" class="form-input"></div>
        <div class="grid grid-cols-3 gap-3">
            <div><label>Rok założenia</label><input type="number" name="founded_year" value="{{ $club->founded_year }}" min="1800" max="2100" class="form-input"></div>
            <div><label>Kolor główny</label><input type="color" name="primary_color" value="{{ $club->primary_color ?? '#003DA5' }}" class="form-input h-10"></div>
            <div><label>Kolor drugoplanowy</label><input type="color" name="secondary_color" value="{{ $club->secondary_color ?? '#FFFFFF' }}" class="form-input h-10"></div>
        </div>
        <div><label>Opis</label><textarea name="description" rows="3" class="form-input">{{ $club->description }}</textarea></div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_main_club" id="is_main" value="1" {{ $club->is_main_club ? 'checked' : '' }} style="accent-color: var(--gold);">
            <label for="is_main" class="mb-0 normal-case text-sm" style="color: var(--text);">Główny klub</label>
        </div>
        <div class="pt-2 flex gap-3">
            <button type="submit" class="btn-primary">Zapisz zmiany</button>
            <a href="{{ route('admin.clubs.index') }}" class="px-4 py-2 rounded text-sm" style="background: var(--surface-3); color: var(--text-muted); border: 1px solid var(--border);">Anuluj</a>
        </div>
    </div>
</form>
@endsection
