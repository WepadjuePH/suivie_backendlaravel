<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Candidat extends Model
{
    use HasFactory;

    protected $table = 'candidats';

    protected $fillable = [
        'user_id',
        'matricule_candidat',
        'nom_candidat',
        'prenom_candidat',
        'date_naissance',
        'lieu_naissance',
        'sexe',
        'nationalite',
        'region_origine',
        'departement_origine',
        'cni',
        'telephone',
        'email',
        'adresse',
        'langue',
        'nom_pere',
        'telephone_pere',
        'nom_mere',
        'telephone_mere',
        'photo',
        'status',
    ];


    protected $casts = [
        'date_naissance' => 'date',
    ];

    protected $hidden = [
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function enroulements()
    {
        return $this->hasMany(Enroulement::class, 'candidat_id');
    }


    public function documents()
    {
        return $this->hasMany(Document::class, 'candidat_id');
    }


    public function informationAcademique()
    {
        return $this->hasOne(InformationAcademique::class, 'candidat_id');
    }


    public function concours()
    {
        return $this->belongsToMany(Concours::class, 'enroulements', 'candidat_id', 'concours_id')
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

    /**
     * MÉTHODES UTILITAIRES
     */

    /**
     * Générer un matricule unique pour le candidat
     */
    public static function genererMatricule(): string
    {
        // Format : AA + 7 chiffres (ex: AA1234567)
        $prefix = 'AA';
        $numero = str_pad(random_int(1, 9999999), 7, '0', STR_PAD_LEFT);

        while (self::where('matricule_candidat', $prefix . $numero)->exists()) {
            $numero = str_pad(random_int(1, 9999999), 7, '0', STR_PAD_LEFT);
        }

        return $prefix . $numero;
    }


    public function getNomCompletAttribute(): string
    {
        return "{$this->prenom_candidat} {$this->nom_candidat}";
    }


    public function aPaiementValide(): bool
    {
        return in_array($this->status, ['paiement_valide', 'enroulement_complet', 'valide']);
    }


    public function aEnroulementComplet(): bool
    {
        return in_array($this->status, ['enroulement_complet', 'valide']);
    }
}

