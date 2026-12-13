<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->string('email')).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => "Trop de tentatives de connexion. Réessaie dans {$seconds} secondes.",
                ]);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Identifiants invalides.',
                ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return redirect()->intended('/incidents');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'string',
            'max:255',
            'email:rfc',
            'regex:/^[^@\s]+@[^@\s.]+\.[^@\s.]{2,}$/',
            'unique:users,email',
        ],
        'password' => [
            'required',
            'confirmed',
            Password::min(8)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols(),
        ],
    ], [
        'email.regex' => 'Veuillez saisir une adresse e-mail complète avec extension de domaine (ex. nom@domaine.com).',
        'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        'password.mixed' => 'Le mot de passe doit contenir au moins une lettre majuscule et une lettre minuscule.',
        'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
        'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
        'password.symbols' => 'Le mot de passe doit contenir au moins un caractère spécial.',
        'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
    ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => Str::lower(trim($validated['email'])),
            'password' => $validated['password'],
            'role' => 'member',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/incidents')->with('status', 'Compte créé avec succès.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
