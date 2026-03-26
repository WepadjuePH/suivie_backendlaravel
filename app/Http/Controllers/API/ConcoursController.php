<?php

namespace App\Http\Controllers\API;

use App\Models\Region;
use App\Models\Filiere;
use App\Models\Concours;
use App\Models\CentreDepot;
use App\Models\CentreExamen;
use Illuminate\Http\Request;

use Illuminate\Routing\Controller;

/**
 * =====================================================
 * CONCOURSCONTROLLER - GESTION DES CONCOURS ET LISTES
 * =====================================================
 */
class ConcoursController extends Controller
{
    /**
     * =====================================================
     * 1. LISTE DES CONCOURS (Public)
     * =====================================================
     *
     * GET /api/concours
     */
    public function index()
    {
        $concours = Concours::whereIn('status', ['en_cours', 'a_venir'])
                            ->orderBy('date_debut', 'desc')
                            ->get();

        return response()->json([
            'success' => true,
            'total' => $concours->count(),
            'concours' => $concours
        ], 200);
    }

    /**
     * =====================================================
     * 2. DÉTAILS D'UN CONCOURS (Public)
     * =====================================================
     *
     * GET /api/concours/{code}
     */
    public function show($code)
    {
        $concours = Concours::where('numero_concours', $code)->first();

        if (!$concours) {
            return response()->json([
                'success' => false,
                'message' => 'Concours introuvable'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'concours' => $concours
        ], 200);
    }

    /**
     * =====================================================
     * 3. LISTE DES FILIÈRES (Public)
     * =====================================================
     *
     * GET /api/filieres
     *
     * EXPLICATION :
     * Le frontend récupère cette liste pour afficher un dropdown.
     * Le candidat choisit une filière, le frontend envoie l'ID.
     */
    public function filieres()
    {
        $filieres = Filiere::all();

        return response()->json([
            'success' => true,
            'total' => $filieres->count(),
            'filieres' => $filieres
        ], 200);
    }

    /**
     * =====================================================
     * 4. LISTE DES CENTRES D'EXAMEN (Public)
     * =====================================================
     *
     * GET /api/centres-examen
     */
    public function centresExamen()
    {
        $centres = CentreExamen::with('region')->get();

        return response()->json([
            'success' => true,
            'total' => $centres->count(),
            'centres' => $centres
        ], 200);
    }

    /**
     * =====================================================
     * 5. LISTE DES CENTRES DE DÉPÔT (Public)
     * =====================================================
     *
     * GET /api/centres-depot
     */
    public function centresDepot()
    {
        $centres = CentreDepot::with('region')->get();

        return response()->json([
            'success' => true,
            'total' => $centres->count(),
            'centres' => $centres
        ], 200);
    }

    /**
     * =====================================================
     * 6. LISTE DES RÉGIONS (Public)
     * =====================================================
     *
     * GET /api/regions
     */
    public function regions()
    {
        $regions = Region::all();

        return response()->json([
            'success' => true,
            'total' => $regions->count(),
            'regions' => $regions
        ], 200);
    }

    /**
     * =====================================================
     * 7. CRÉER UN CONCOURS (Admin)
     * =====================================================
     *
     * POST /api/admin/concours
     */
    public function store(Request $request)
    {
        $request->validate([
            'libelle_concours' => 'required|string|max:255',
            'session_concours' => 'required|string|max:50',
            'cursus' => 'required|string|max:100',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'date_examen' => 'required|date|after:date_fin',
            'frais_inscription' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $concours = new Concours();
        $concours->numero_concours = Concours::genererNumeroConcours();
        $concours->libelle_concours = $request->libelle_concours;
        $concours->session_concours = $request->session_concours;
        $concours->cursus = $request->cursus;
        $concours->date_debut = $request->date_debut;
        $concours->date_fin = $request->date_fin;
        $concours->date_examen = $request->date_examen;
        $concours->frais_inscription = $request->frais_inscription;
        $concours->description = $request->description;
        $concours->status = 'en_cours';
        $concours->save();

        return response()->json([
            'success' => true,
            'message' => 'Concours créé avec succès',
            'concours' => $concours
        ], 201);
    }
}
