<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class Concours extends Model
{
    use HasFactory;

    protected $table = 'concours';

    protected $fillable = [
        'numero_concours',
        'libelle_concours',
        'session_concours',
        'cursus',
        'date_debut',
        'date_fin',
        'date_examen',
        'frais_inscription',
        'description',
        'status',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'date_examen' => 'date',
        'frais_inscription' => 'decimal:2',
    ];

    public function enroulements()
    {
        return $this->hasMany(Enroulement::class, 'concours_id');
    }


    public function candidats()
    {
        return $this->belongsToMany(Candidat::class, 'enroulements', 'concours_id', 'candidat_id')
                    ->withPivot([
                        'numero_inscription',
                        'code_paiement',
                        'date_enroulement',
                        'qr_code_path',
                        'fiche_pdf_path',
                        'code_candidat',
                        'status_validation',
                        'commentaire_admin',
                        'date_validation'
                    ])
                    ->withTimestamps();
    }

    public static function genererNumeroConcours(): string
    {
        $annee = date('Y');
        $numero = str_pad(random_int(1, 999), 3, '0', STR_PAD_LEFT);

        $numeroConcours = "CONC-{$annee}-{$numero}";


        while (self::where('numero_concours', $numeroConcours)->exists()) {
            $numero = str_pad(random_int(1, 999), 3, '0', STR_PAD_LEFT);
            $numeroConcours = "CONC-{$annee}-{$numero}";
        }

        return $numeroConcours;
    }


    public function inscriptionsOuvertes(): bool
    {
        $aujourd_hui = Carbon::now()->startOfDay();

        return $this->status === 'en_cours'
            && $aujourd_hui->gte($this->date_debut)
            && $aujourd_hui->lte($this->date_fin);
    }


    public function inscriptionsCloturees(): bool
    {
        return $this->status === 'cloture'
            || Carbon::now()->startOfDay()->gt($this->date_fin);
    }


    public function nombreCandidats(): int
    {
        return $this->enroulements()->count();
    }


    public function nombreCandidatsValides(): int
    {
        return $this->enroulements()
                    ->where('status_validation', 'valide')
                    ->count();
    }

    public function nombreCandidatsEnAttente(): int
    {
        return $this->enroulements()
                    ->where('status_validation', 'en_attente')
                    ->count();
    }
}
