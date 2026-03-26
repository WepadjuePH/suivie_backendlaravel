<?php

namespace App\Http\Controllers\Web;

use App\Models\Filiere;
use App\Models\Candidat;
use App\Models\Concours;
use App\Models\Document;
use App\Models\Paiement;
use App\Models\CentreDepot;
use App\Models\Enroulement;
use App\Models\CentreExamen;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\InformationAcademique;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user() || !Auth::user()->isCandidat()) {
                return redirect('/login')->withErrors(['access' => 'Accès réservé aux candidats']);
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $user = Auth::user();
        $candidat = $user->candidat;
        $enroulement = Enroulement::where('candidat_id', $candidat->id)->with('concours')->first();

        return view('candidate.dashboard', compact('candidat', 'enroulement'));
    }

    public function showDeclarePaymentForm()
    {
        $concours = Concours::where('status', 'en_cours')->get();
        return view('candidate.payer', compact('concours'));
    }

    public function storePayment(Request $request)
    {
        $request->validate([
            'code_concours' => 'required|exists:concours,numero_concours',
            'montant_paye' => 'required|numeric|min:0',
        ]);

        $user = Auth::user();
        $candidat = $user->candidat;
        $concours = Concours::where('numero_concours', $request->code_concours)->first();

        if ($request->montant_paye != $concours->frais_inscription) {
            return back()->withErrors(['montant_paye' => 'Montant incorrect, attendu: ' . $concours->frais_inscription])->withInput();
        }

        $paiementExistant = Paiement::whereHas('enroulement', function ($query) use ($candidat, $concours) {
            $query->where('candidat_id', $candidat->id)->where('concours_id', $concours->id);
        })->first();

        if ($paiementExistant) {
            return back()->withErrors(['paiement' => 'Vous avez déjà une demande de paiement pour ce concours'])->withInput();
        }

        DB::beginTransaction();
        try {
            $enroulement = new Enroulement();
            $enroulement->candidat_id = $candidat->id;
            $enroulement->concours_id = $concours->id;
            $enroulement->code_candidat = Enroulement::genererCodeCandidat();
            $enroulement->date_enroulement = now();
            $enroulement->status_validation = 'en_attente';
            $enroulement->save();

            $paiement = new Paiement();
            $paiement->enroulement_id = $enroulement->id;
            $paiement->code_paiement = 'TEMP-' . time();
            $paiement->montant = $concours->frais_inscription;
            $paiement->date_paiement = now();
            $paiement->mode_paiement = 'mobile_money';
            $paiement->status = 'en_attente';
            $paiement->save();

            $candidat->status = 'en_attente';
            $candidat->save();

            DB::commit();

            return redirect()->route('candidate.dashboard')->with('success', 'Frais déclarés, en attente de validation par l\'administration');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la déclaration: ' . $e->getMessage()]);
        }
    }

    public function showCompleteEnroulement()
    {
        $filieres = Filiere::all();
        $centresExamen = CentreExamen::all();
        $centresDepot = CentreDepot::all();
        return view('candidate.enroulement', compact('filieres', 'centresExamen', 'centresDepot'));
    }

    public function storeCompleteEnroulement(Request $request)
    {
        $request->validate([
            'date_naissance' => 'required|date|before:today',
            'lieu_naissance' => 'required|string|max:100',
            'sexe' => 'required|in:Masculin,Feminin',
            'nationalite' => 'required|string|max:50',
            'langue' => 'required|in:Francais,Anglais',
            'nom_pere' => 'required|string|max:100',
            'nom_mere' => 'required|string|max:100',
            'filiere_id' => 'required|exists:filieres,id',
            'diplome_admission' => 'required|string|max:100',
            'mention' => 'required|in:PASSABLE,ASSEZ_BIEN,BIEN,TRES_BIEN,NON_APPLICABLE',
            'annee_diplome' => 'required|integer|min:1990|max:2026',
            'etablissement_origine' => 'required|string|max:255',
            'centre_examen_id' => 'required|exists:centres_examen,id',
            'centre_depot_id' => 'required|exists:centres_depot,id',
        ]);

        $user = Auth::user();
        $candidat = $user->candidat;

        if ($candidat->status !== 'paiement_valide') {
            return back()->withErrors(['status' => 'Votre paiement doit être validé avant de compléter l\'enrôlement']);
        }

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

        return redirect()->route('candidate.dashboard')->with('success', 'Enrôlement complété avec succès');
    }

    public function showUploadForm()
    {
        return view('candidate.upload');
    }

    public function uploadDocument(Request $request)
    {
        $request->validate([
            'type_document' => 'required|in:cni,diplome,photo,acte_naissance',
            'fichier' => 'required|file|max:5120',
        ]);

        $user = Auth::user();
        $candidat = $user->candidat;

        $file = $request->file('fichier');
        $filename = $candidat->id . '_' . $request->type_document . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('documents', $filename, 'public');

        $document = new Document();
        $document->candidat_id = $candidat->id;
        $document->type_document = $request->type_document;
        $document->chemin_fichier = $path;
        $document->nom_fichier = $file->getClientOriginalName();
        $document->save();

        return redirect()->route('candidate.dashboard')->with('success', 'Document uploadé avec succès');
    }
}
