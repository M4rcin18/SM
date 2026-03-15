{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Stal Mielec Archive</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        :root { --stal-blue: #003DA5; --surface: #0D0D0D; --surface-2: #161616; --border: #2A2A2A; --text: #E8E8E8; --text-muted: #888; }
        body { font-family: 'Barlow', sans-serif; background: var(--surface); color: var(--text); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .font-display { font-family: 'Barlow Condensed', sans-serif; }
        .form-input { background: var(--surface-2); border: 1px solid var(--border); color: var(--text); border-radius: 6px; padding: 0.625rem 0.875rem; width: 100%; font-size: 0.9rem; }
        .form-input:focus { outline: none; border-color: var(--stal-blue); }
        label { font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); display: block; margin-bottom: 0.375rem; }
    </style>
</head>
<body>
<div class="w-full max-w-sm mx-auto px-4">

    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full mb-4"
             style="background: var(--stal-blue);">
            <span class="font-display font-900 text-white text-lg">STL</span>
        </div>
        <h1 class="font-display font-900 text-3xl text-white uppercase">Stal Mielec</h1>
        <p class="text-sm mt-1" style="color: var(--text-muted);">Archive Admin Panel</p>
    </div>

    <div class="rounded-xl p-8" style="background: var(--surface-2); border: 1px solid var(--border);">
        @if($errors->any())
        <div class="mb-4 px-4 py-3 rounded text-sm" style="background: rgba(239,68,68,0.1); border: 1px solid #ef4444; color: #fca5a5;">
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-input" required autofocus>
            </div>
            <div>
                <label for="password">Hasło</label>
                <input id="password" type="password" name="password" class="form-input" required>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="remember" style="accent-color: var(--stal-blue);">
                <label for="remember" class="mb-0 normal-case" style="color: var(--text-muted);">Zapamiętaj mnie</label>
            </div>
            <button type="submit" class="w-full py-3 rounded-lg font-600 text-white transition-opacity hover:opacity-90"
                    style="background: var(--stal-blue);">
                Zaloguj się
            </button>
        </form>
    </div>

    <div class="text-center mt-6">
        <a href="{{ route('home') }}" class="text-sm transition-colors hover:text-white"
           style="color: var(--text-muted);">← Powrót do strony głównej</a>
    </div>
</div>
</body>
</html>
