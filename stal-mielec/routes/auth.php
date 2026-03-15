<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {

    Route::get('/login', fn() => view('auth.login'))->name('login');

    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            Log::info('Admin login success', [
                'user_id' => Auth::id(),
                'email'   => Auth::user()->email,
                'ip'      => $request->ip(),
                'ua'      => $request->userAgent(),
            ]);

            return redirect()->intended(route('admin.matches.index'));
        }

        Log::warning('Failed login attempt', [
            'email' => $request->input('email'),
            'ip'    => $request->ip(),
        ]);

        return back()
            ->withErrors(['email' => 'Nieprawidłowy adres e-mail lub hasło.'])
            ->onlyInput('email');

    })->name('login.post')->middleware('throttle.login');

});

Route::post('/logout', function (Request $request) {
    Log::info('Admin logout', ['user_id' => Auth::id(), 'ip' => $request->ip()]);

    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->name('logout')->middleware('auth');
