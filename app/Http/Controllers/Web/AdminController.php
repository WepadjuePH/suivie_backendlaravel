<?php

namespace App\Http\Controllers\Web;

use App\Models\Candidat;
use App\Models\Paiement;
use App\Models\Enroulement;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user() || !Auth::user()->isAdmin()) {
                return redirect('/login')->withErrors(['access' => 'Accès réservé aux administrateurs']);
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $paiements = Paiement::with(['enroulement.candidat', 'enroulement.concours'])
                             ->orderBy('created_at', 'desc')
                             ->get();

        return view('admin.dashboard', compact('paiements'));
    }

    public function valider($id)
    {
        $paiement = Paiement::with(['enroulement.candidat', 'enroulement.concours'])->find($id);

        if (!$paiement) {
            return back()->withErrors(['paiement' => 'Paiement introuvable']);
        }

        if ($paiement->status !== 'en_attente') {
            return back()->withErrors(['paiement' => 'Ce paiement a déjà été traité']);
        }

        $admin = Auth::user();

        DB::beginTransaction();
        try {
            $codePaiement = 'PAY-' . date('Y') . '-' . strtoupper(substr(md5(time() . $paiement->id), 0, 6));

            while (Paiement::where('code_paiement', $codePaiement)->exists()) {
                $codePaiement = 'PAY-' . date('Y') . '-' . strtoupper(substr(md5(time() + rand()), 0, 6));
            }

            $paiement->code_paiement = $codePaiement;
            $paiement->status = 'valide';
            $paiement->date_validation = now();
            $paiement->valide_par = $admin->id;
            $paiement->save();

            $enroulement = $paiement->enroulement;
            $enroulement->code_paiement = $codePaiement;
            $enroulement->numero_inscription = Enroulement::genererNumeroInscription();
            $enroulement->status_validation = 'valide';
            $enroulement->date_validation = now();
            $enroulement->save();

            $candidat = $enroulement->candidat;
            $candidat->matricule_candidat = $enroulement->numero_inscription;
            $candidat->status = 'paiement_valide';
            $candidat->save();

            DB::commit();

            return back()->with('success', 'Paiement validé, code: ' . $codePaiement);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la validation: ' . $e->getMessage()]);
        }
    }

    public function rejeter(Request $request, $id)
    {
        $request->validate(['commentaire' => 'required|string|max:500']);

        $paiement = Paiement::with(['enroulement.candidat'])->find($id);

        if (!$paiement) {
            return back()->withErrors(['paiement' => 'Paiement introuvable']);
        }

        $admin = Auth::user();

        $paiement->status = 'rejete';
        $paiement->commentaire = $request->commentaire;
        $paiement->date_validation = now();
        $paiement->valide_par = $admin->id;
        $paiement->save();

        $enroulement = $paiement->enroulement;
        $enroulement->status_validation = 'rejete';
        $enroulement->commentaire_admin = $request->commentaire;
        $enroulement->save();

        $candidat = $enroulement->candidat;
        $candidat->status = 'paiement_rejete';
        $candidat->save();

        return back()->with('success', 'Paiement rejeté');
    }
}
