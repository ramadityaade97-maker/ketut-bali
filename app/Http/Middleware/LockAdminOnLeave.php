<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LockAdminOnLeave
{
    /**
     * Mengunci sesi admin begitu user meninggalkan area admin.
     *
     * Effect: password wajib dimasukkan lagi setiap kali membuka
     * /admin/bookings atau /admin/reviews dari halaman website,
     * tapi navigasi di dalam area admin tidak mengganggu.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $prefix = trim((string) config('admin.path_prefix', 'admin/'), '/').'/';
        $path = trim($request->path(), '/');

        $isAdminArea = $path === trim($prefix, '/') || str_starts_with($path, $prefix);

        if (! $isAdminArea) {
            $request->session()->forget(config('admin.session_key', 'admin_unlocked'));
            $request->session()->forget(config('admin.inside_key', 'admin_inside'));
        }

        return $next($request);
    }
}
