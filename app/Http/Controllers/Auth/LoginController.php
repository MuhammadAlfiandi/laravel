<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class LoginController extends Controller
{
    /**
     * Tampilkan form login admin.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi admin.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Nama login wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $login = trim((string) $credentials['login']);
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        $remember = $request->boolean('remember');

        try {
            if (Auth::attempt([$field => $login, 'password' => $credentials['password']], $remember)) {
                $request->session()->regenerate();

                return redirect()->intended(route('admin.dashboard'));
            }
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withErrors(['login' => 'Layanan login belum siap. Silakan coba beberapa saat lagi.'])
                ->onlyInput('login');
        }

        return back()
            ->withErrors(['login' => 'Nama login atau password tidak sesuai.'])
            ->onlyInput('login');
    }

    /**
     * Logout admin.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
