<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    /**
     * Halaman minta password.
     */
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get(config('admin.inside_key', 'admin_inside')) === true) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    /**
     * Cek password lalu buka sesi admin.
     */
    public function login(Request $request): RedirectResponse
    {
        $expected = (string) config('admin.password', '');

        // Fail-closed: kalau password belum diset, admin tidak bisa diakses.
        if ($expected === '') {
            return back()
                ->withErrors(['password' => 'Admin password belum dikonfigurasi di server. Set ADMIN_PASSWORD lalu deploy ulang.'])
                ->with('locked', true);
        }

        $throttleKey = 'admin-login|'.Str::lower((string) $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['password' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik."])
                ->with('locked', true);
        }

        $request->validate([
            'password' => 'required|string',
        ]);

        $given = (string) $request->input('password');

        if (! hash_equals($expected, $given)) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withErrors(['password' => 'Password salah.'])
                ->with('locked', true);
        }

        RateLimiter::clear($throttleKey);

        $request->session()->regenerate();
        $request->session()->put(config('admin.session_key', 'admin_unlocked'), true);
        $request->session()->put(config('admin.inside_key', 'admin_inside'), true);

        $intended = $request->session()->pull('admin_intended');

        return redirect()->to($intended ?: route('admin.dashboard'));
    }

    /**
     * Kunci lagi / logout admin.
     */
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(config('admin.session_key', 'admin_unlocked'));
        $request->session()->forget(config('admin.inside_key', 'admin_inside'));
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Sesi admin ditutup.');
    }
}
