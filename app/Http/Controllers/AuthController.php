<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Afficher la page de connexion
    public function showLogin()
    {
        // Si l'utilisateur est déjà connecté
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }

        return view('auth.login');
    }

    // Connexion normale : étudiant ou professeur
    public function login(Request $request)
    {
        return $this->authenticate($request, false);
    }

    // Connexion réservée aux professeurs
    public function adminLogin(Request $request)
    {
        return $this->authenticate($request, true);
    }

    // Méthode commune pour vérifier les identifiants
    private function authenticate(Request $request, bool $adminOnly)
    {
        // 1. Vérifier les données envoyées
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Veuillez saisir votre adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'password.required' => 'Veuillez saisir votre mot de passe.',
        ]);

        // 2. Préparer la clé pour limiter les tentatives
        $key = Str::lower($request->email) . '|' . $request->ip();

        // 3. Vérifier si le nombre de tentatives est dépassé
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()
                ->withErrors([
                    'email' => 'Trop de tentatives. Réessayez dans une minute.'
                ])
                ->onlyInput('email');
        }

        // 4. Vérifier l'e-mail et le mot de passe
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            RateLimiter::hit($key, 60);

            return back()
                ->withErrors([
                    'email' => 'Identifiants incorrects.'
                ])
                ->onlyInput('email');
        }

        // 5. Récupérer l'utilisateur connecté
        $user = Auth::user();

        // 6. Vérifier le rôle depuis la base de données
        if ($adminOnly && $user->role !== 'professeur') {
            Auth::logout();

            return back()
                ->withErrors([
                    'email' => 'Cette page est réservée aux professeurs.'
                ])
                ->onlyInput('email');
        }

        if (!in_array($user->role, ['etudiant', 'professeur'])) {
            Auth::logout();

            return back()
                ->withErrors([
                    'email' => 'Rôle utilisateur non autorisé.'
                ])
                ->onlyInput('email');
        }

        // 7. Régénérer la session après connexion
        $request->session()->regenerate();

        // 8. Réinitialiser le compteur des tentatives
        RateLimiter::clear($key);

        // 9. Rediriger selon le rôle
        return $this->redirectToDashboard();
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // Redirection selon le rôle
    private function redirectToDashboard()
    {
        $user = Auth::user();

        if ($user->role === 'professeur') {
            return redirect('/professeur/dashboard');
        }

        return redirect('/etudiant/dashboard');
    }
}
