<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ThrottleLogin
{
    public function __construct(
        protected RateLimiter $limiter
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->hasTooManyAttempts($request)) {
            return $this->sendLockoutResponse($request);
        }

        $response = $next($request);

        // Clear rate limiter on successful login (200 redirect to admin)
        if ($response->getStatusCode() < 400) {
            $this->clearAttempts($request);
        } else {
            $this->incrementAttempts($request);
        }

        return $response;
    }

    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(
            Str::lower($request->input('email')) . '|' . $request->ip()
        );
    }

    protected function hasTooManyAttempts(Request $request): bool
    {
        return $this->limiter->tooManyAttempts($this->throttleKey($request), 5);
    }

    protected function incrementAttempts(Request $request): void
    {
        $this->limiter->hit($this->throttleKey($request), 60);
    }

    protected function clearAttempts(Request $request): void
    {
        $this->limiter->clear($this->throttleKey($request));
    }

    protected function sendLockoutResponse(Request $request): Response
    {
        $seconds = $this->limiter->availableIn($this->throttleKey($request));

        return back()->withErrors([
            'email' => "Zbyt wiele nieudanych prób logowania. Spróbuj ponownie za {$seconds} sekund.",
        ])->withInput($request->only('email'));
    }
}
