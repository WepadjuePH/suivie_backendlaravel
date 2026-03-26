<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use App\Models\Candidat;
use App\Models\Concours;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * =====================================================
 * AUTHCONTROLLER - AUTHENTIFICATION CANDIDAT
 * =====================================================
 *
 * EXPLICATION :
 * Ce controller gère l'inscription et la connexion des CANDIDATS uniquement.
 * L'admin a son propre controller (AdminAuthController).
 */
class AuthController extends Controller
{
    /**
     * =====================================================
     * 1. INSCRIPTION CANDIDAT
     * =====================================================
     *
     * POST /api/register
     *
     * EXPLICATION :
     * Le candidat crée son compte en choisissant un concours.
     * Il reçoit les détails du concours et les instructions de paiement.
     */
    public function register(Request $request)
    {
        // VALIDATION DES DONNÉES
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed', // confirmed = password_confirmation requis
            'telephone' => 'required|string|max:20',
            'code_concours' => 'required|string|exists:concours,numero_concours',
        ]);

        // RÉCUPÉRER LE CONCOURS
        $concours = Concours::where('numero_concours', $request->code_concours)->first();

        if (!$concours) {
            return response()->json([
                'success' => false,
                'message' => 'Concours introuvable'
            ], 404);
        }

        // VÉRIFIER QUE LE CONCOURS EST OUVERT
        if ($concours->status !== 'en_cours') {
            return response()->json([
                'success' => false,
                'message' => 'Ce concours n\'est pas ouvert aux inscriptions',
                'status_concours' => $concours->status
            ], 422);
        }

        // CRÉER L'UTILISATEUR
        $user = new User();
        $user->name = $request->prenom . ' ' . $request->nom;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 'candidat';
        $user->is_active = true;
        $user->save();

        // CRÉER LE PROFIL CANDIDAT
        $candidat = new Candidat();
        $candidat->user_id = $user->id;
        $candidat->nom_candidat = strtoupper($request->nom);
        $candidat->prenom_candidat = ucwords(strtolower($request->prenom));
        $candidat->email = $request->email;
        $candidat->telephone = $request->telephone;
        $candidat->status = 'en_attente';
        $candidat->save();

        return response()->json([
            'success' => true,
            'message' => 'Compte cree avec succes pour le concours ' . $concours->libelle_concours,
            'candidat' => [
                'id' => $candidat->id,
                'nom' => $candidat->prenom_candidat . ' ' . $candidat->nom_candidat,
                'email' => $candidat->email,
                'telephone' => $candidat->telephone,
            ],
            'concours' => [
                'numero_concours' => $concours->numero_concours,
                'libelle_concours' => $concours->libelle_concours,
                'session_concours' => $concours->session_concours,
                'cursus' => $concours->cursus,
                'date_debut' => $concours->date_debut,
                'date_fin' => $concours->date_fin,
                'date_examen' => $concours->date_examen,
                'frais_inscription' => $concours->frais_inscription,
                'description' => $concours->description,
                'status' => $concours->status,
            ],
            'prochaine_etape' => 'Veuillez payer les frais d\'inscription de ' . $concours->frais_inscription . ' FCFA',
            'instructions' => [
                'action' => 'Appelez l\'endpoint POST /api/payer-frais',
                'donnees_requises' => ['email', 'code_concours', 'montant_paye']
            ]
        ], 201);
    }

    /**
     * =====================================================
     * 2. CONNEXION CANDIDAT (avec code de paiement)
     * =====================================================
     *
     * POST /api/login
     *
     * EXPLICATION :
     * Le candidat se connecte APRÈS que son paiement a été validé.
     * Il doit fournir : email + code_paiement + password
     */
    public function login(Request $request)
    {
        // VALIDATION
        $request->validate([
            'email' => 'required|email',
            'code_paiement' => 'required|string',
            'password' => 'required|string',
        ]);

        // VÉRIFIER EMAIL + PASSWORD
        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if (!Auth::guard('api')->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Email ou mot de passe incorrect'
            ], 401);
        }

        // RÉCUPÉRER L'UTILISATEUR
        $user = Auth::guard('api')->user();

        // VÉRIFIER QUE C'EST UN CANDIDAT
        if ($user->role !== 'candidat') {
            Auth::guard('api')->logout();
            return response()->json([
                'success' => false,
                'message' => 'Accès réservé aux candidats. Utilisez /api/admin/login pour vous connecter.'
            ], 403);
        }

        $candidat = $user->candidat;

        if (!$candidat) {
            return response()->json([
                'success' => false,
                'message' => 'Profil candidat introuvable'
            ], 404);
        }

        // VÉRIFIER LE CODE DE PAIEMENT
        $paiement = $candidat->enroulements()
            ->whereHas('paiement', function($query) use ($request) {
                $query->where('code_paiement', $request->code_paiement);
            })
            ->with('paiement')
            ->first();

        if (!$paiement) {
            Auth::guard('api')->logout();
            return response()->json([
                'success' => false,
                'message' => 'Code de paiement invalide ou inexistant'
            ], 422);
        }

        $paiementInfo = $paiement->paiement;

        // VÉRIFIER LE STATUT DU PAIEMENT
        if ($paiementInfo->status === 'en_attente') {
            Auth::guard('api')->logout();
            return response()->json([
                'success' => false,
                'message' => 'Votre paiement est en cours de vérification par l\'administration. Veuillez patienter.',
                'status_paiement' => 'en_attente'
            ], 403);
        }

        if ($paiementInfo->status === 'rejete') {
            Auth::guard('api')->logout();
            return response()->json([
                'success' => false,
                'message' => 'Votre paiement a été rejeté.',
                'raison' => $paiementInfo->commentaire,
                'status_paiement' => 'rejete'
            ], 403);
        }

        // PAIEMENT VALIDÉ ! Générer le token
        $token = Auth::guard('api')->login($user);

        // METTRE À JOUR LE STATUT DU CANDIDAT
        if ($candidat->status === 'compte_cree' || $candidat->status === 'paiement_en_attente') {
            $candidat->status = 'paiement_valide';
            $candidat->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie ! Bienvenue ' . $candidat->prenom_candidat,
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => 3600,
            'candidat' => [
                'id' => $candidat->id,
                'nom_complet' => $candidat->prenom_candidat . ' ' . $candidat->nom_candidat,
                'email' => $candidat->email,
                'status' => $candidat->status,
                'enroulement_termine' => $candidat->status === 'enroulement_complet',
            ]
        ], 200);
    }

    /**
     * =====================================================
     * 3. PROFIL DU CANDIDAT CONNECTÉ
     * =====================================================
     *
     * GET /api/me
     */
    public function me()
    {
        $user = Auth::guard('api')->user();
        $candidat = $user->candidat;

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'candidat' => $candidat
        ], 200);
    }

    /**
     * =====================================================
     * 4. DÉCONNEXION
     * =====================================================
     *
     * POST /api/logout
     */
    public function logout()
    {
        Auth::guard('api')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie'
        ], 200);
    }
}
