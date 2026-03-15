{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin – @yield('title', 'Stal Mielec Archive')</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --stal-blue: #003DA5; --gold: #C9A84C;
            --surface: #0D0D0D; --surface-2: #161616; --surface-3: #1F1F1F;
            --border: #2A2A2A; --text: #E8E8E8; --text-muted: #888;
        }
        body { font-family: 'Barlow', sans-serif; background: var(--surface); color: var(--text); }
        .font-display { font-family: 'Barlow Condensed', sans-serif; }
        .admin-nav a { display: block; padding: 0.5rem 1rem; border-radius: 4px; font-size: 0.875rem; color: var(--text-muted); transition: all 0.15s; }
        .admin-nav a:hover, .admin-nav a.active { background: var(--surface-3); color: white; }
        .form-input { background: var(--surface-2); border: 1px solid var(--border); color: var(--text); border-radius: 6px; padding: 0.5rem 0.75rem; width: 100%; font-size: 0.875rem; }
        .form-input:focus { outline: none; border-color: var(--stal-blue); }
        .btn-primary { background: var(--stal-blue); color: white; padding: 0.5rem 1.25rem; border-radius: 6px; font-size: 0.875rem; font-weight: 600; transition: opacity 0.15s; }
        .btn-primary:hover { opacity: 0.9; }
        .btn-danger { background: #dc2626; color: white; padding: 0.5rem 1rem; border-radius: 6px; font-size: 0.875rem; font-weight: 600; }
        label { font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); display: block; margin-bottom: 0.375rem; }
    </style>
</head>
<body>
<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="w-56 flex-shrink-0 border-r" style="background: var(--surface-2); border-color: var(--border);">
        <div class="p-4 border-b" style="border-color: var(--border);">
            <a href="{{ route('home') }}" class="font-display font-800 text-white text-lg uppercase">Stal Mielec</a>
            <div class="text-xs" style="color: var(--text-muted);">Admin Panel</div>
        </div>
        <nav class="admin-nav p-3 space-y-1">
            <a href="{{ route('admin.matches.index') }}" class="{{ request()->routeIs('admin.matches.*') ? 'active' : '' }}">⚽ Mecze</a>
            <a href="{{ route('admin.players.index') }}" class="{{ request()->routeIs('admin.players.*') ? 'active' : '' }}">👤 Zawodnicy</a>
            <a href="{{ route('admin.seasons.index') }}" class="{{ request()->routeIs('admin.seasons.*') ? 'active' : '' }}">📅 Sezony</a>
            <a href="{{ route('admin.competitions.index') }}" class="{{ request()->routeIs('admin.competitions.*') ? 'active' : '' }}">🏆 Rozgrywki</a>
            <a href="{{ route('admin.clubs.index') }}" class="{{ request()->routeIs('admin.clubs.*') ? 'active' : '' }}">🔵 Kluby</a>
            <a href="{{ route('admin.coaches.index') }}" class="{{ request()->routeIs('admin.coaches.*') ? 'active' : '' }}">🎽 Trenerzy</a>
        </nav>
        <div class="p-3 border-t mt-auto" style="border-color: var(--border);">
            <a href="{{ route('home') }}" class="text-xs" style="color: var(--text-muted);">← Strona główna</a>
        </div>
    </aside>

    {{-- Content --}}
    <div class="flex-1 flex flex-col">
        <header class="px-6 py-4 border-b flex items-center justify-between" style="border-color: var(--border);">
            <h1 class="font-display font-700 text-white text-xl">@yield('title')</h1>
            <div class="flex items-center gap-3">
                <span class="text-sm" style="color: var(--text-muted);">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="text-xs" style="color: var(--text-muted);">Logout</button>
                </form>
            </div>
        </header>
        @if(session('success'))
        <div class="mx-6 mt-4 px-4 py-3 rounded text-sm" style="background: rgba(22,163,74,0.15); border: 1px solid #16a34a; color: #4ade80;">
            {{ session('success') }}
        </div>
        @endif
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
