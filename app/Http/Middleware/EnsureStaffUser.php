<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffUser
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Hanya izinkan admin dan security untuk mengakses panel pengelolaan
        if (!in_array($user->role, ['admin', 'security'])) {
            // Jika akun civitas, arahkan ke Portal Civitas
            if (method_exists($user, 'isCivitas') && $user->isCivitas()) {
                return redirect()->route('civitas.portal')->with('error', 'Halaman tersebut khusus bagi Administrator dan Petugas Keamanan Gerbang.');
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman tersebut.');
        }

        return $next($request);
    }
}
