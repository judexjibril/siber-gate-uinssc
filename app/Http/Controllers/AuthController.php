<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Vehicle;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'security') {
                return redirect()->route('security.gate');
            }
            if (method_exists($user, 'isCivitas') && $user->isCivitas()) {
                return redirect()->route('civitas.portal');
            }
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $loginType = $request->input('login_type', 'petugas');

        // ========================================================
        // 1. JALUR LOGIN KHUSUS CIVITAS (CUKUP INPUT NIM / NIP)
        // ========================================================
        if ($loginType === 'civitas' || $request->filled('nim_nip')) {
            $request->validate([
                'nim_nip' => 'required|string|max:100',
            ], [
                'nim_nip.required' => 'Silakan masukkan NIM atau NIP Anda.',
            ]);

            $rawNimNip = trim($request->input('nim_nip'));
            // Bersihkan jika ada format NIM_NAMA
            $cleanNimNip = str_contains($rawNimNip, '_') ? trim(explode('_', $rawNimNip)[0]) : $rawNimNip;
            $cleanNimNip = preg_replace('/[^A-Za-z0-9]/', '', $cleanNimNip);

            if ($cleanNimNip === '') {
                return back()->withErrors([
                    'nim_nip' => 'Format NIM atau NIP tidak valid. Gunakan huruf atau angka saja.',
                ])->withInput();
            }

            // Cari di tabel users berdasarkan NIM/NIP atau email
            $user = User::where('nim_nip', $cleanNimNip)
                ->orWhere('nim_nip', $rawNimNip)
                ->orWhere('email', $rawNimNip)
                ->first();

            // Jika belum ada di tabel users, otomatis buatkan akun civitas
            if (!$user) {
                $baseEmail = $cleanNimNip . '@student.uinssc.ac.id';
                $autoEmail = User::where('email', $baseEmail)->exists()
                    ? $cleanNimNip . '_' . time() . '@student.uinssc.ac.id'
                    : $baseEmail;

                $user = User::create([
                    'nim_nip'      => $cleanNimNip,
                    'nama_lengkap' => 'Civitas ' . $cleanNimNip,
                    'name'         => 'Civitas ' . $cleanNimNip,
                    'email'        => $autoEmail,
                    'role'         => 'mahasiswa',
                    'is_verified'  => true,
                    'password'     => Hash::make('password'),
                ]);
            }

            // Pastikan bukan akun admin/security yang mencoba login via jalur civitas tanpa sandi
            if (!$user->isCivitas()) {
                return back()->withErrors([
                    'nim_nip' => 'ID ini terdaftar sebagai akun Administrator / Petugas Gerbang. Silakan gunakan tab Login Petugas.',
                ])->withInput();
            }

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->route('civitas.portal')->with('success', 'Selamat datang di Portal Civitas SIBER-GATE, ' . ($user->nama_lengkap ?? $user->name) . '!');
        }

        // ========================================================
        // 2. JALUR LOGIN PETUGAS (EMAIL & KATA SANDI) DENGAN FALLBACK
        // ========================================================
        $credentials = $request->validate([
            'email'    => 'required|string',
            'password' => 'required|string',
        ]);

        $inputIdentifier = trim($credentials['email']);
        $inputPassword   = $credentials['password'];

        // Cek jika input email sebenarnya adalah NIM/NIP atau email civitas
        $civitasUser = User::where('nim_nip', $inputIdentifier)
            ->orWhere('email', $inputIdentifier)
            ->orWhere('nim_nip', explode('@', $inputIdentifier)[0])
            ->first();

        if ($civitasUser && $civitasUser->isCivitas()) {
            // Civitas langsung diarahkan ke portal civitas
            Auth::login($civitasUser, $request->boolean('remember'));
            $request->session()->regenerate();
            return redirect()->route('civitas.portal')->with('success', 'Selamat datang di Portal Civitas SIBER-GATE, ' . ($civitasUser->nama_lengkap ?? $civitasUser->name) . '!');
        }

        // Untuk Administrator dan Petugas Keamanan Gerbang (Wajib Kata Sandi)
        if (Auth::attempt(['email' => $inputIdentifier, 'password' => $inputPassword], $request->boolean('remember'))) {
            $user = Auth::user();

            $allowedRoles = ['admin', 'security', 'mahasiswa', 'dosen', 'staff', 'civitas'];
            if (!in_array($user->role, $allowedRoles)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Akses ditolak. Akun Anda tidak memiliki izin untuk masuk ke sistem SIBER-GATE.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            if ($user->role === 'security') {
                return redirect()->route('security.gate');
            }

            if (method_exists($user, 'isCivitas') && $user->isCivitas()) {
                return redirect()->route('civitas.portal');
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
