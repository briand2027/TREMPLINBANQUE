<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserAuthController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->dashboardRedirect(Auth::user()->role);
        }

        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Adresse e-mail ou mot de passe incorrect.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = Auth::user();

        if (! in_array($user->role, ['admin', 'client'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => 'Ce compte ne dispose pas d’un espace de connexion actif.'])->onlyInput('email');
        }

        if ($user->role === 'admin' && $user->status !== 'approved') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => 'L’accès administrateur de ce compte n’est pas actif.'])->onlyInput('email');
        }

        if ($user->role === 'client' && ! $user->email_verified_at) {
            return redirect()->route('verification.notice');
        }

        return $this->dashboardRedirect($user->role);
    }

    private function dashboardRedirect(string $role): RedirectResponse
    {
        return $role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('client.dashboard');
    }
}
