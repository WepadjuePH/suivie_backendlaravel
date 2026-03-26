<?php

namespace App\Http\Controllers\Web;

use App\Models\User;
use App\Models\Candidat;
use App\Models\Concours;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Redirect based on role
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', 'Connexion réussie');
            }

            // Default to candidate dashboard (or intended if present)
            return redirect()->intended(route('candidate.dashboard'))->with('success', 'Connexion réussie');
        }

        return back()->withErrors(['email' => 'Email ou mot de passe incorrect'])->withInput();
    }

    public function showRegisterForm()
    {
        $concours = Concours::whereIn('status', ['en_cours', 'a_venir'])->get();
        return view('auth.register', compact('concours'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'telephone' => 'required|string|max:20',
            'code_concours' => 'required|string|exists:concours,numero_concours',
        ]);

        $concours = Concours::where('numero_concours', $request->code_concours)->first();

        if (!$concours || $concours->status !== 'en_cours') {
            return back()->withErrors(['code_concours' => 'Concours introuvable ou fermé'])->withInput();
        }

        // Créer l'utilisateur
        $user = User::create([
            'name' => $request->prenom . ' ' . $request->nom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'candidat',
            'is_active' => true,
        ]);

        // Créer le profil candidat
        $candidat = Candidat::create([
            'user_id' => $user->id,
            'nom_candidat' => strtoupper($request->nom),
            'prenom_candidat' => ucwords(strtolower($request->prenom)),
            'email' => $request->email,
            'telephone' => $request->telephone,
            'status' => 'en_attente',
        ]);

        Auth::login($user);

        return redirect()->route('candidate.dashboard')->with('success', 'Compte créé, connectez-vous et déclarez votre paiement');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Déconnexion réussie');
    }
}
