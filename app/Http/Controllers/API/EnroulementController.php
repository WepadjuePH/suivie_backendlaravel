<?php

namespace App\Http\Controllers\API;

use App\Models\Candidat;
use App\Models\Document;
use App\Models\Enroulement;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\InformationAcademique;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * =====================================================
 * ENROULEMENTCONTROLLER - COMPLÉTER L'ENRÔLEMENT
 * =====================================================
 *
 * EXPLICATION :
 * Le candidat remplit son dossier en UNE SEULE FOIS.
 * Le frontend gère les étapes (étape 1, 2, 3...).
 * Quand il clique "Finaliser", tout est envoyé ici.
 * 
 * APPROCHE REST PURE :
 * - Backend retourne uniquement du JSON
 * - Frontend génère le PDF avec les données reçues
 */
class EnroulementController extends Controller
{
    /**
     * =====================================================
     * 1. COMPLÉTER L'ENRÔLEMENT (Un seul endpoint)
     * =====================================================
     *
     * POST /api/completer-enroulement
     *
     * EXPLICATION :
     * Le frontend envoie TOUTES les données en une seule requête.
     * Le backend enregistre tout et retourne les données en JSON.
     */
    public function completerEnroulement(Request $request)
    {
        $user = auth()->guard('api')->user();
        $candidat = $user->candidat;

        if (!$candidat) {
            return response()->json([
                'success' => false,
                'message' => 'Profil candidat introuvable'
            ], 404);
        }

        // VÉRIFIER QUE LE PAIEMENT EST VALIDÉ
        if ($candidat->status !== 'paiement_valide') {
            return response()->json([
                'success' => false,
                'message' => 'Votre paiement doit être validé avant de compléter l\'enrôlement',
                'status_actuel' => $candidat->status
            ], 403);
        }

        // VALIDATION COMPLÈTE
        $request->validate([
            // Infos personnelles
            'date_naissance' => 'required|date|before:today',
            'lieu_naissance' => 'required|string|max:100',
            'sexe' => 'required|in:Masculin,Feminin',
            'nationalite' => 'required|string|max:50',
            'region_origine' => 'nullable|string|max:100',
            'departement_origine' => 'nullable|string|max:100',
            'cni' => 'nullable|string|max:50',
            'adresse' => 'nullable|string|max:255',
            'langue' => 'required|in:Francais,Anglais',

            // Parents
            'nom_pere' => 'required|string|max:100',
            'telephone_pere' => 'nullable|string|max:20',
            'nom_mere' => 'required|string|max:100',
            'telephone_mere' => 'nullable|string|max:20',

            // Infos académiques
            'filiere_id' => 'required|exists:filieres,id',
            'diplome_admission' => 'required|string|max:100',
            'mention' => 'required|in:PASSABLE,ASSEZ_BIEN,BIEN,TRES_BIEN,NON_APPLICABLE',
            'annee_diplome' => 'required|integer|min:1990|max:2026',
            'etablissement_origine' => 'required|string|max:255',
            'centre_examen_id' => 'required|exists:centres_examen,id',
            'centre_depot_id' => 'required|exists:centres_depot,id',
        ]);

        // METTRE À JOUR LE CANDIDAT
        $candidat->date_naissance = $request->date_naissance;
        $candidat->lieu_naissance = $request->lieu_naissance;
        $candidat->sexe = $request->sexe;
        $candidat->nationalite = $request->nationalite;
        $candidat->region_origine = $request->region_origine;
        $candidat->departement_origine = $request->departement_origine;
        $candidat->cni = $request->cni;
        $candidat->adresse = $request->adresse;
        $candidat->langue = $request->langue;
        $candidat->nom_pere = strtoupper($request->nom_pere);
        $candidat->telephone_pere = $request->telephone_pere;
        $candidat->nom_mere = strtoupper($request->nom_mere);
        $candidat->telephone_mere = $request->telephone_mere;
        $candidat->status = 'enroulement_complet';
        $candidat->save();

        // CRÉER/METTRE À JOUR LES INFOS ACADÉMIQUES
        $infoAcademique = InformationAcademique::updateOrCreate(
            ['candidat_id' => $candidat->id],
            [
                'filiere_id' => $request->filiere_id,
                'diplome_admission' => $request->diplome_admission,
                'mention' => $request->mention,
                'annee_diplome' => $request->annee_diplome,
                'etablissement_origine' => $request->etablissement_origine,
                'centre_examen_id' => $request->centre_examen_id,
                'centre_depot_id' => $request->centre_depot_id,
            ]
        );

        // RÉCUPÉRER L'ENROULEMENT
        $enroulement = Enroulement::where('candidat_id', $candidat->id)->first();

        // RETOURNER LES DÉTAILS COMPLETS (avec noms, pas seulement IDs)
        return response()->json([
            'success' => true,
            'message' => 'Enrôlement complété avec succès !',
            'candidat' => [
                'nom_complet' => $candidat->prenom_candidat . ' ' . $candidat->nom_candidat,
                'numero_inscription' => $enroulement->numero_inscription,
                'code_candidat' => $enroulement->code_candidat,
                'status' => $candidat->status,
            ],
            'informations_academiques' => [
                'filiere' => [
                    'id' => $infoAcademique->filiere->id,
                    'nom' => $infoAcademique->filiere->libelle_filiere,
                ],
                'centre_examen' => [
                    'id' => $infoAcademique->centreExamen->id,
                    'nom' => $infoAcademique->centreExamen->nom_centre,
                    'adresse' => $infoAcademique->centreExamen->adresse,
                ],
                'centre_depot' => [
                    'id' => $infoAcademique->centreDepot->id,
                    'nom' => $infoAcademique->centreDepot->nom_centre,
                    'adresse' => $infoAcademique->centreDepot->adresse,
                ],
            ],
            'prochaine_etape' => 'Récupérez vos données via /api/donnees-fiche pour générer votre fiche'
        ], 200);
    }

    /**
     * =====================================================
     * 2. STATUT DE L'ENROULEMENT
     * =====================================================
     *
     * GET /api/mon-enroulement
     */
    public function monEnroulement()
    {
        $user = auth()->guard('api')->user();
        $candidat = $user->candidat;
        $enroulement = Enroulement::where('candidat_id', $candidat->id)
                                  ->with(['concours'])
                                  ->first();

        return response()->json([
            'success' => true,
            'candidat' => [
                'nom_complet' => $candidat->prenom_candidat . ' ' . $candidat->nom_candidat,
                'status' => $candidat->status,
                'enroulement_complet' => $candidat->status === 'enroulement_complet',
            ],
            'enroulement' => $enroulement ? [
                'numero_inscription' => $enroulement->numero_inscription,
                'code_candidat' => $enroulement->code_candidat,
                'concours' => $enroulement->concours->libelle_concours,
            ] : null
        ], 200);
    }

    /**
     * =====================================================
     * 3. DONNÉES COMPLÈTES POUR GÉNÉRATION PDF (FRONTEND)
     * =====================================================
     *
     * GET /api/donnees-fiche
     * 
     * EXPLICATION :
     * Retourne TOUTES les données en JSON pour que le frontend
     * génère le PDF lui-même (approche REST pure).
     */
    public function donneesFiche()
    {
        $user = auth()->guard('api')->user();
        $candidat = $user->candidat;
        
        if (!$candidat) {
            return response()->json([
                'success' => false,
                'message' => 'Profil candidat introuvable'
            ], 404);
        }

        if ($candidat->status !== 'enroulement_complet') {
            return response()->json([
                'success' => false,
                'message' => 'Enroulement non complété',
                'status_actuel' => $candidat->status
            ], 403);
        }

        $enroulement = Enroulement::where('candidat_id', $candidat->id)
                                  ->with(['concours'])
                                  ->first();

        if (!$enroulement) {
            return response()->json([
                'success' => false,
                'message' => 'Enroulement introuvable'
            ], 404);
        }

        $infoAcademique = InformationAcademique::where('candidat_id', $candidat->id)
                                               ->with(['filiere', 'centreExamen', 'centreDepot'])
                                               ->first();

        // Données pour le QR Code
        $qrCodeData = [
            'numero_inscription' => $enroulement->numero_inscription,
            'code_candidat' => $enroulement->code_candidat,
            'nom' => $candidat->nom_candidat,
            'prenom' => $candidat->prenom_candidat,
        ];

        return response()->json([
            'success' => true,
            'data' => [
                // En-tête
                'concours' => [
                    'libelle' => $enroulement->concours->libelle_concours,
                    'cursus' => $enroulement->concours->cursus,
                    'annee' => $enroulement->concours->annee_concours,
                ],
                
                // Numéro d'inscription
                'numero_inscription' => $enroulement->numero_inscription,
                'code_candidat' => $enroulement->code_candidat,
                
                // Informations personnelles
                'informations_personnelles' => [
                    'nom' => strtoupper($candidat->nom_candidat),
                    'prenom' => $candidat->prenom_candidat,
                    'date_naissance' => $candidat->date_naissance,
                    'lieu_naissance' => $candidat->lieu_naissance,
                    'sexe' => $candidat->sexe,
                    'nationalite' => $candidat->nationalite,
                    'cni' => $candidat->cni,
                    'telephone' => $candidat->telephone,
                    'email' => $candidat->email,
                    'langue' => $candidat->langue,
                    'adresse' => $candidat->adresse,
                    'region_origine' => $candidat->region_origine,
                    'departement_origine' => $candidat->departement_origine,
                ],
                
                // Informations académiques
                'informations_academiques' => $infoAcademique ? [
                    'filiere' => $infoAcademique->filiere->libelle_filiere,
                    'diplome_admission' => $infoAcademique->diplome_admission,
                    'mention' => $infoAcademique->mention,
                    'annee_diplome' => $infoAcademique->annee_diplome,
                    'etablissement_origine' => $infoAcademique->etablissement_origine,
                    'centre_examen' => [
                        'nom' => $infoAcademique->centreExamen->nom_centre,
                        'adresse' => $infoAcademique->centreExamen->adresse,
                    ],
                    'centre_depot' => [
                        'nom' => $infoAcademique->centreDepot->nom_centre,
                        'adresse' => $infoAcademique->centreDepot->adresse,
                    ],
                ] : null,
                
                // Parents
                'parents' => [
                    'nom_pere' => $candidat->nom_pere,
                    'telephone_pere' => $candidat->telephone_pere,
                    'nom_mere' => $candidat->nom_mere,
                    'telephone_mere' => $candidat->telephone_mere,
                ],
                
                // Données pour QR Code (le frontend génère le QR code avec ces données)
                'qr_code_data' => json_encode($qrCodeData),
                
                // Date d'impression
                'date_impression' => now()->format('d/m/Y'),
            ]
        ], 200);
    }

    /**
     * =====================================================
     * 4. UPLOAD DOCUMENTS
     * =====================================================
     *
     * POST /api/upload-document
     */
    public function uploadDocument(Request $request)
    {
        $request->validate([
            'type_document' => 'required|in:cni,diplome,photo,acte_naissance',
            'fichier' => 'required|file|max:5120', // 5MB max
        ]);

        $user = auth()->guard('api')->user();
        $candidat = $user->candidat;

        // Upload du fichier
        $file = $request->file('fichier');
        $filename = $candidat->id . '_' . $request->type_document . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('documents', $filename, 'public');

        // Enregistrer dans la table documents
        $document = new Document();
        $document->candidat_id = $candidat->id;
        $document->type_document = $request->type_document;
        $document->chemin_fichier = $path;
        $document->nom_fichier = $file->getClientOriginalName();
        $document->save();

        return response()->json([
            'success' => true,
            'message' => 'Document uploadé avec succès',
            'document' => [
                'id' => $document->id,
                'type' => $document->type_document,
                'url' => url('storage/' . $path),
            ]
        ], 201);
    }
}
