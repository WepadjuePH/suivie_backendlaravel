<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\AdminAuthController;
use App\Http\Controllers\API\ConcoursController;
use App\Http\Controllers\API\PaiementController;
use App\Http\Controllers\API\EnroulementController;

/**
 * =====================================================
 * ROUTES API COMPLÈTES - SYSTÈME SGEE
 * =====================================================
 *
 * STRUCTURE :
 * 1. Routes publiques (sans token)
 * 2. Routes candidat (avec token candidat)
 * 3. Routes admin (avec token admin)
 */

/*
|--------------------------------------------------------------------------
| 1. ROUTES PUBLIQUES (Sans authentification)
|--------------------------------------------------------------------------
*/

// ===== AUTHENTIFICATION =====
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);

// ===== CONCOURS & LISTES =====
Route::get('/concours', [ConcoursController::class, 'index']);
Route::get('/concours/{code}', [ConcoursController::class, 'show']);
Route::get('/filieres', [ConcoursController::class, 'filieres']);
Route::get('/centres-examen', [ConcoursController::class, 'centresExamen']);
Route::get('/centres-depot', [ConcoursController::class, 'centresDepot']);
Route::get('/regions', [ConcoursController::class, 'regions']);

// ===== PAIEMENT (avant connexion) =====
Route::post('/payer-frais', [PaiementController::class, 'payerFrais']);

/*
|--------------------------------------------------------------------------
| 2. ROUTES PROTÉGÉES (Authentification requise)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->group(function () {

    // ===== PROFIL & DÉCONNEXION (tous) =====
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |----------------------------------------------------------------------
    | 2.1 ROUTES CANDIDAT (role:candidat)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:candidat')->group(function () {

        // Enrôlement
        Route::post('/completer-enroulement', [EnroulementController::class, 'completerEnroulement']);
        Route::get('/mon-enroulement', [EnroulementController::class, 'monEnroulement']);

        // Documents
        Route::post('/upload-document', [EnroulementController::class, 'uploadDocument']);

        // Fiche (données JSON pour génération PDF côté frontend)
        Route::get('/donnees-fiche', [EnroulementController::class, 'donneesFiche']);

    });

    /*
    |----------------------------------------------------------------------
    | 2.2 ROUTES ADMIN (role:admin)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->group(function () {

        // Gestion concours
        Route::post('/concours', [ConcoursController::class, 'store']);

        // Gestion paiements
        Route::get('/paiements-en-attente', [PaiementController::class, 'listeEnAttente']);
        Route::post('/valider-paiement/{id}', [PaiementController::class, 'valider']);
        Route::post('/rejeter-paiement/{id}', [PaiementController::class, 'rejeter']);

    });

});

/**
 * =====================================================
 * LISTE COMPLÈTE DES ENDPOINTS
 * =====================================================
 *
 * PUBLIC
 * ------
 * POST   /api/register                       - Inscription candidat
 * POST   /api/login                          - Connexion candidat (avec code)
 * POST   /api/admin/login                    - Connexion admin (sans code)
 * GET    /api/concours                       - Liste des concours
 * GET    /api/concours/{code}                - Détails d'un concours
 * GET    /api/filieres                       - Liste des filières
 * GET    /api/centres-examen                 - Liste centres examen
 * GET    /api/centres-depot                  - Liste centres dépôt
 * GET    /api/regions                        - Liste des régions
 * POST   /api/payer-frais                    - Déclarer un paiement
 *
 * PROTÉGÉ - TOUS
 * --------------
 * GET    /api/me                             - Mon profil
 * POST   /api/logout                         - Déconnexion
 *
 * PROTÉGÉ - CANDIDAT
 * ------------------
 * POST   /api/completer-enroulement          - Compléter tout le dossier
 * GET    /api/mon-enroulement                - Statut enrôlement
 * POST   /api/upload-document                - Upload documents
 * GET    /api/telecharger-fiche              - Télécharger fiche PDF
 *
 * PROTÉGÉ - ADMIN
 * ---------------
 * POST   /api/admin/concours                 - Créer concours
 * GET    /api/admin/paiements-en-attente     - Liste paiements à valider
 * POST   /api/admin/valider-paiement/{id}    - Valider un paiement
 * POST   /api/admin/rejeter-paiement/{id}    - Rejeter un paiement
 */
