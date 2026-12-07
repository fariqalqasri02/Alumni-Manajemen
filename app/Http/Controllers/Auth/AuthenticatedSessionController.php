<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View|RedirectResponse
    {
        // Jika user alumni sudah login, langsung ke dashboard alumni
        if (Auth::check() && ! Auth::user()->isAdmin()) {
            return redirect()->route('dashboard');
        }

        // Jika admin membuka /login atau tamu, tampilkan halaman login alumni
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Jika sebelumnya ada sesi admin yang login, logout sesi lama terlebih dahulu
        if (Auth::check()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $request->authenticate();

        $request->session()->regenerate();

        if ($request->user()->isAdmin()) {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if ($request->filled('redirect_to')) {
            $target = (string) $request->input('redirect_to');
            if ($this->isSafeRedirectUrl($target, $request)) {
                return redirect($target);
            }
        }

        return redirect('/');
    }

    protected function isSafeRedirectUrl(string $target, Request $request): bool
    {
        if (preg_match('/[\r\n\\\\]/', $target)) {
            return false;
        }

        if (str_starts_with($target, '/') && ! str_starts_with($target, '//')) {
            return true;
        }

        $parsed = parse_url($target);
        if (! is_array($parsed) || isset($parsed['user']) || isset($parsed['pass'])) {
            return false;
        }

        $scheme = strtolower($parsed['scheme'] ?? '');
        $host = strtolower($parsed['host'] ?? '');

        return in_array($scheme, ['http', 'https'], true)
            && $host !== ''
            && $host === strtolower($request->getHost());
    }
}
