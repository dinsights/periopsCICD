<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTrustedDevice
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
    $user = Auth::user();

    if (!$user || !$user->mfa_enabled) {
        return $next($request);
    }

    $fingerprint = $this->generateFingerprint($request);
    $trusted = collect($user->trusted_devices ?? []);

    $isTrusted = $trusted->contains(fn ($device) =>
        $device['fingerprint'] === $fingerprint
    );

    if (!$isTrusted) {
        session(['mfa_required' => true]);
        return redirect()->route('mfa.challenge');
    }

    return $next($request);
}

private function generateFingerprint(Request $request): string
{
    return hash('sha256', $request->ip() . $request->header('User-Agent'));
}
}
