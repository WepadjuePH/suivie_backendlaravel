<?php

namespace App\Http\Controllers\API;

use App\Models\Candidat;
use App\Models\Concours;
use App\Models\Paiement;
use App\Models\Enroulement;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

/**
 * =====================================================
 * PAIEMENTCONTROLLER - GESTION DES PAIEMENTS
 * =====================================================
 */
class PaiementController extends Controller
{
    /**
     * =====================================================
     * 1. DÉCLARER UN PAIEMENT
     * =====================================================
     *
     * POST /api/payer-frais
     *
     * EXPLICATION :
     * Le candidat déclare qu'il a payé les frais du concours.
     * Le système vérifie que le montant est EXACTEMENT celui attendu.
     */
    public function payerFrais(Request $request)
    {
        // VALIDATION
        $request->validate([
            'email' => 'required|email|exists:candidats,email',
            'code_concours' => 'required|string|exists:concours,numero_concours',
            'montant_paye' => 'required|numeric|min:0',
        ]);

        // RÉCUPÉRER LE CANDIDAT
        $candidat = Candidat::where('email', $request->email)->first();

        // RÉCUPÉRER LE CONCOURS
        $concours = Concours::where('numero_concours', $request->code_concours)->first();

        // VÉRIFIER QUE LE MONTANT EST CORRECT
        if ($request->montant_paye != $concours->frais_inscription) {
            return response()->json([
                'success' => false,
                'message' => 'Montant incorrect',
                'montant_attendu' => $concours->frais_inscription . ' FCFA',
                'montant_recu' => $request->montant_paye . ' FCFA',
                'erreur' => 'Le montant doit être EXACTEMENT ' . $concours->frais_inscription . ' FCFA (ni plus, ni moins)'
            ], 422);
        }

        // VÉRIFIER SI LE CANDIDAT A DÉJÀ PAYÉ POUR CE CONCOURS
        $paiementExistant = Paiement::whereHas('enroulement', function($query) use ($candidat, $concours) {
            $query->where('candidat_id', $candidat->id)
                  ->where('concours_id', $concours->id);
        })->first();

        if ($paiementExistant) {
            return response()->json([
                'success' => false,
                'message' => 'Vous avez déjà une demande de paiement pour ce concours',
                'status_paiement' => $paiementExistant->status,
                'code_paiement' => $paiementExistant->status === 'valide' ? $paiementExistant->code_paiement : null
            ], 422);
        }

        // CRÉER L'ENROULEMENT ET LE PAIEMENT
        DB::beginTransaction();
        try {
            // CRÉER L'ENROULEMENT
            $enroulement = new Enroulement();
            $enroulement->candidat_id = $candidat->id;
            $enroulement->concours_id = $concours->id;
            $enroulement->numero_inscription = null; // Sera généré après validation
            $enroulement->code_paiement = null; // Sera généré par l'admin
            $enroulement->code_candidat = Enroulement::genererCodeCandidat();
            $enroulement->date_enroulement = now();
            $enroulement->status_validation = 'en_attente';
            $enroulement->save();

            // CRÉER LE PAIEMENT
            $paiement = new Paiement();
            $paiement->enroulement_id = $enroulement->id;
            $paiement->code_paiement = 'TEMP-' . time(); // Code temporaire
            $paiement->montant = $concours->frais_inscription;
            $paiement->date_paiement = now();
            $paiement->mode_paiement = 'mobile_money'; // Par défaut
            $paiement->status = 'en_attente';
            $paiement->save();

            // METTRE À JOUR LE STATUT DU CANDIDAT
            $candidat->status = 'en_attente';
            $candidat->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Frais d\'examen déclarés avec succès',
                'candidat' => [
                    'nom' => $candidat->prenom_candidat . ' ' . $candidat->nom_candidat,
                    'email' => $candidat->email,
                    'telephone' => $candidat->telephone,
                ],
                'concours' => [
                    'numero_concours' => $concours->numero_concours,
                    'libelle_concours' => $concours->libelle_concours,
                    'frais_inscription' => $concours->frais_inscription . ' FCFA',
                ],
                'paiement' => [
                    'montant_paye' => $request->montant_paye . ' FCFA',
                    'status' => 'en_attente',
                    'date' => $paiement->created_at->format('d/m/Y H:i'),
                ],
                'instructions' => [
                    'etape_1' => 'Votre demande de paiement a été enregistrée',
                    'etape_2' => 'L\'administration va vérifier votre paiement',
                    'etape_3' => 'Vous recevrez un CODE DE PAIEMENT une fois validé',
                    'etape_4' => 'Connectez-vous avec : email + code_paiement + password',
                ],
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement du paiement',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * 2. LISTE DES PAIEMENTS EN ATTENTE (Admin)
     * =====================================================
     *
     * GET /api/admin/paiements-en-attente
     */
    public function listeEnAttente()
    {
        $paiements = Paiement::with(['enroulement.candidat', 'enroulement.concours'])
                             ->where('status', 'en_attente')
                             ->orderBy('created_at', 'desc')
                             ->get();

        $data = $paiements->map(function ($paiement) {
            $candidat = $paiement->enroulement->candidat;
            $concours = $paiement->enroulement->concours;

            return [
                'paiement_id' => $paiement->id,
                'candidat' => [
                    'id' => $candidat->id,
                    'nom' => $candidat->prenom_candidat . ' ' . $candidat->nom_candidat,
                    'email' => $candidat->email,
                    'telephone' => $candidat->telephone,
                ],
                'concours' => [
                    'numero_concours' => $concours->numero_concours,
                    'libelle' => $concours->libelle_concours,
                ],
                'montant' => $paiement->montant . ' FCFA',
                'date_demande' => $paiement->created_at->format('d/m/Y H:i'),
            ];
        });

        return response()->json([
            'success' => true,
            'total' => $data->count(),
            'paiements_en_attente' => $data
        ], 200);
    }

    /**
     * =====================================================
     * 3. VALIDER UN PAIEMENT (Admin)
     * =====================================================
     *
     * POST /api/admin/valider-paiement/{id}
     */
    public function valider($id)
    {
        $paiement = Paiement::with(['enroulement.candidat', 'enroulement.concours'])->find($id);

        if (!$paiement) {
            return response()->json([
                'success' => false,
                'message' => 'Paiement introuvable'
            ], 404);
        }

        if ($paiement->status !== 'en_attente') {
            return response()->json([
                'success' => false,
                'message' => 'Ce paiement a déjà été traité',
                'status_actuel' => $paiement->status
            ], 422);
        }

        $admin = auth()->guard('api')->user();

        DB::beginTransaction();
        try {
            // GÉNÉRER LE CODE DE PAIEMENT UNIQUE
            $codePaiement = 'PAY-' . date('Y') . '-' . strtoupper(substr(md5(time() . $paiement->id), 0, 6));

            // Vérifier l'unicité
            while (Paiement::where('code_paiement', $codePaiement)->exists()) {
                $codePaiement = 'PAY-' . date('Y') . '-' . strtoupper(substr(md5(time() + rand()), 0, 6));
            }

            // METTRE À JOUR LE PAIEMENT
            $paiement->code_paiement = $codePaiement;
            $paiement->status = 'valide';
            $paiement->date_validation = now();
            $paiement->valide_par = $admin->id;
            $paiement->save();

            // METTRE À JOUR L'ENROULEMENT
            $enroulement = $paiement->enroulement;
            $enroulement->code_paiement = $codePaiement;
            $enroulement->numero_inscription = Enroulement::genererNumeroInscription();
            $enroulement->status_validation = 'valide';
            $enroulement->date_validation = now();
            $enroulement->save();

            // METTRE À JOUR LE CANDIDAT
            $candidat = $enroulement->candidat;
            $candidat->matricule_candidat = $enroulement->numero_inscription;
            $candidat->status = 'paiement_valide';
            $candidat->save();

            DB::commit();

            // TODO : Envoyer email au candidat avec le code

            return response()->json([
                'success' => true,
                'message' => 'Paiement validé avec succès',
                'code_genere' => $codePaiement,
                'candidat' => [
                    'nom' => $candidat->prenom_candidat . ' ' . $candidat->nom_candidat,
                    'email' => $candidat->email,
                    'numero_inscription' => $enroulement->numero_inscription,
                ],
                'instructions' => [
                    'action' => 'Envoyez ce CODE au candidat par email ou SMS',
                    'code' => $codePaiement,
                    'message_a_envoyer' => 'Bonjour ' . $candidat->prenom_candidat . ', votre paiement a été validé. Votre code de connexion est : ' . $codePaiement,
                ]
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la validation',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================================================
     * 4. REJETER UN PAIEMENT (Admin)
     * =====================================================
     *
     * POST /api/admin/rejeter-paiement/{id}
     */
    public function rejeter(Request $request, $id)
    {
        $request->validate([
            'commentaire' => 'required|string|max:500'
        ]);

        $paiement = Paiement::with(['enroulement.candidat'])->find($id);

        if (!$paiement) {
            return response()->json([
                'success' => false,
                'message' => 'Paiement introuvable'
            ], 404);
        }

        $admin = auth()->guard('api')->user();

        // METTRE À JOUR LE PAIEMENT
        $paiement->status = 'rejete';
        $paiement->commentaire = $request->commentaire;
        $paiement->date_validation = now();
        $paiement->valide_par = $admin->id;
        $paiement->save();

        // METTRE À JOUR L'ENROULEMENT
        $enroulement = $paiement->enroulement;
        $enroulement->status_validation = 'rejete';
        $enroulement->commentaire_admin = $request->commentaire;
        $enroulement->save();

        // METTRE À JOUR LE CANDIDAT
        $candidat = $enroulement->candidat;
        $candidat->status = 'paiement_rejete';
        $candidat->save();

        // TODO : Envoyer email au candidat

        return response()->json([
            'success' => true,
            'message' => 'Paiement rejeté',
            'raison' => $request->commentaire
        ], 200);
    }
}
