<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Support\Format;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.masuk');
    }

    public function store(Request $request): RedirectResponse
    {
        $email = trim((string) $request->input('email', ''));
        $password = (string) $request->input('password', '');

        $pengguna = Pengguna::where('email', $email)->first();

        // AB-27: Login gagal (email tidak terdaftar atau kata sandi salah) memakai satu pesan yang sama
        if (! $pengguna || $password === '' || ! Hash::check($password, $pengguna->password)) {
            return back()
                ->withInput(['email' => $email])
                ->withErrors(['login' => 'Email atau kata sandi salah.']);
        }

        // AB-26: Pengguna dengan aktif = 0 tidak bisa login
        if (! $pengguna->aktif) {
            return back()
                ->withInput(['email' => $email])
                ->withErrors(['login' => 'Akun Anda nonaktif. Hubungi admin.']);
        }

        Auth::login($pengguna);
        $request->session()->regenerate();

        // AB-28: Arahkan ke halaman awal sesuai peran
        return redirect()->to(Format::berandaPeran($pengguna->peran));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
