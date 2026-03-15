<!DOCTYPE html>
<html lang="pl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="description" content="@yield('meta_description', 'Stal Mielec – historyczne archiwum klubu piłkarskiego. Statystyki, mecze, zawodnicy i sezony.')">
    <meta property="og:title" content="@yield('title', 'Stal Mielec Archive')">
    <meta property="og:description" content="@yield('meta_description', 'Football archive – Stal Mielec')">
    <meta property="og:type" content="website">
    <link rel="canonical" href="{{ url()->current() }}">

    <title>@yield('title', 'Stal Mielec Archive')</title>

    <!-- Google Fonts: Barlow Condensed (display) + Barlow (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --stal-blue:   #003DA5;
            --stal-blue-light: #1a56c4;
            --gold:        #C9A84C;
            --surface:     #0D0D0D;
            --surface-2:   #161616;
            --surface-3:   #1F1F1F;
            --border:      #2A2A2A;
            --text:        #E8E8E8;
            --text-muted:  #888;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Barlow', sans-serif;
            background-color: var(--surface);
            color: var(--text);
            min-height: 100vh;
        }

        .font-display {
            font-family: 'Barlow Condensed', sans-serif;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--surface-2); }
        ::-webkit-scrollbar-thumb { background: var(--stal-blue); border-radius: 2px; }

        /* Stat card */
        .stat-card {
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 1.25rem;
            transition: border-color 0.2s;
        }
        .stat-card:hover { border-color: var(--stal-blue); }

        /* Score badge */
        .score-badge {
            background: var(--stal-blue);
            color: white;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: 0.05em;
            padding: 0.35rem 1rem;
            border-radius: 2px;
        }

        /* Result pill */
        .result-w { background: #16a34a; color: white; }
        .result-d { background: #ca8a04; color: white; }
        .result-l { background: #dc2626; color: white; }

        /* Timeline */
        .timeline-event {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--border);
        }
        .timeline-event:last-child { border-bottom: none; }
        .timeline-minute {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            color: var(--text-muted);
            width: 3rem;
            text-align: right;
            flex-shrink: 0;
        }

        /* Table */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: 0.75rem;
            color: var(--text-muted);
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }
        .data-table td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border);
            font-size: 0.9rem;
        }
        .data-table tr:hover td { background: var(--surface-3); }
        .data-table tr.highlight td { background: rgba(0,61,165,0.15); }

        /* Form indicator */
        .form-w { background: #16a34a; }
        .form-d { background: #ca8a04; }
        .form-l { background: #dc2626; }

        /* Animations */
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .animate-in { animation: fadeIn 0.4s ease both; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
    </style>

    @stack('styles')
</head>
<body>

{{-- ====== NAVBAR ====== --}}
<header class="sticky top-0 z-50" style="background: rgba(13,13,13,0.95); backdrop-filter: blur(8px); border-bottom: 1px solid var(--border);">
    <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-16">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 transition-transform group-hover:scale-110"
                 style="background: var(--stal-blue);">
                <span class="font-display font-900 text-white text-xs leading-none">STL</span>
            </div>
            <div>
                <div class="font-display font-800 text-white text-lg leading-none tracking-wide">STAL MIELEC</div>
                <div class="text-xs leading-none" style="color: var(--gold); letter-spacing: 0.2em;">ARCHIVE</div>
            </div>
        </a>

        {{-- Nav Links --}}
        <nav class="hidden md:flex items-center gap-1">
            @foreach([
                ['matches.index', 'Mecze'],
                ['players.index', 'Zawodnicy'],
                ['seasons.index', 'Sezony'],
                ['competitions.index', 'Rozgrywki'],
                ['coaches.index', 'Trenerzy'],
            ] as [$route, $label])
            <a href="{{ route($route) }}"
               class="px-3 py-1.5 rounded text-sm font-medium transition-colors
                      {{ request()->routeIs(str_replace('.index', '.*', $route)) ? 'text-white' : 'hover:text-white' }}"
               style="{{ request()->routeIs(str_replace('.index', '.*', $route)) ? 'color: white; background: var(--surface-3);' : 'color: var(--text-muted);' }}">
                {{ $label }}
            </a>
            @endforeach
        </nav>

        {{-- Right side --}}
        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('admin.matches.index') }}"
                   class="text-xs font-medium px-3 py-1.5 rounded transition-colors"
                   style="background: var(--stal-blue); color: white;">
                    Admin
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-xs" style="color: var(--text-muted);">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="text-xs" style="color: var(--text-muted);">Login</a>
            @endauth

            {{-- Mobile menu button --}}
            <button id="mobile-menu-btn" class="md:hidden p-2 rounded" style="color: var(--text-muted);">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile nav --}}
    <div id="mobile-menu" class="hidden md:hidden border-t" style="border-color: var(--border); background: var(--surface-2);">
        <div class="px-4 py-3 space-y-1">
            @foreach([
                ['matches.index', 'Mecze'],
                ['players.index', 'Zawodnicy'],
                ['seasons.index', 'Sezony'],
                ['competitions.index', 'Rozgrywki'],
                ['coaches.index', 'Trenerzy'],
            ] as [$route, $label])
            <a href="{{ route($route) }}"
               class="block px-3 py-2 rounded text-sm"
               style="color: var(--text-muted);">{{ $label }}</a>
            @endforeach
        </div>
    </div>
</header>

{{-- Flash messages --}}
@if(session('success'))
<div class="max-w-7xl mx-auto px-4 pt-4">
    <div class="rounded px-4 py-3 text-sm font-medium" style="background: rgba(22,163,74,0.15); border: 1px solid #16a34a; color: #4ade80;">
        {{ session('success') }}
    </div>
</div>
@endif

{{-- Main content --}}
<main class="max-w-7xl mx-auto px-4 py-8">
    @yield('content')
</main>

{{-- Footer --}}
<footer class="mt-16 border-t" style="border-color: var(--border); background: var(--surface-2);">
    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="font-display font-700 text-white text-lg mb-2">STAL MIELEC ARCHIVE</div>
                <p class="text-sm leading-relaxed" style="color: var(--text-muted);">
                    Historyczne archiwum polskiego klubu piłkarskiego Stal Mielec. Statystyki, mecze, zawodnicy od 1939 roku.
                </p>
            </div>
            <div>
                <div class="font-display font-700 text-white text-sm uppercase tracking-wider mb-3">Sekcje</div>
                <ul class="space-y-1 text-sm" style="color: var(--text-muted);">
                    <li><a href="{{ route('matches.index') }}" class="hover:text-white transition-colors">Mecze</a></li>
                    <li><a href="{{ route('players.index') }}" class="hover:text-white transition-colors">Zawodnicy</a></li>
                    <li><a href="{{ route('seasons.index') }}" class="hover:text-white transition-colors">Sezony</a></li>
                    <li><a href="{{ route('competitions.index') }}" class="hover:text-white transition-colors">Rozgrywki</a></li>
                    <li><a href="{{ route('coaches.index') }}" class="hover:text-white transition-colors">Trenerzy</a></li>
                </ul>
            </div>
            <div>
                <div class="font-display font-700 text-white text-sm uppercase tracking-wider mb-3">Klub</div>
                <ul class="space-y-1 text-sm" style="color: var(--text-muted);">
                    <li>Założony: 1939</li>
                    <li>Miasto: Mielec</li>
                    <li>Stadion: Stadion Miejski</li>
                    <li>Barwy: Niebiesko-białe</li>
                </ul>
            </div>
        </div>
        <div class="mt-8 pt-8 border-t text-xs text-center" style="border-color: var(--border); color: var(--text-muted);">
            © {{ date('Y') }} Stal Mielec Archive · Nieoficjalny portal historyczny
        </div>
    </div>
</footer>

<script>
    document.getElementById('mobile-menu-btn')?.addEventListener('click', () => {
        document.getElementById('mobile-menu')?.classList.toggle('hidden');
    });
</script>

@stack('scripts')
</body>
</html>
