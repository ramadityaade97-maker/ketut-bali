<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Area admin hanya terbuka bila user SEDANG berada di dalam area admin
     * dengan password yang sudah benar pada kunjungan ini.
     *
     * Begitu user menyentuh halaman publik, sesi admin dikunci lagi
     * (lihat middleware LockAdminOnLeave).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $insideKey = config('admin.inside_key', 'admin_inside');

        if ($request->session()->get($insideKey) === true) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        // Simpan tujuan agar setelah password benar user kembali ke halaman itu.
        $request->session()->put('admin_intended', $request->fullUrl());

        return redirect()->route('admin.login');
    }
}
