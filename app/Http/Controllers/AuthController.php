<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Login form.
     */
    public function login(): View
    {
        $profil = \App\Models\Profil::first();
        return view('auth.login', compact('profil'));
    }

    /**
     * Login authentication (NO CAPTCHA).
     */
    public function authenticate(Request $request): RedirectResponse
    {
        // VALIDASI TANPA CAPTCHA
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username tidak boleh kosong.',
            'password.required' => 'Password tidak boleh kosong.',
        ]);

        // COBA LOGIN
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard.index'));
        }

        // LOGIN GAGAL
        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau Password salah.');
    }

    /**
     * Logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}
