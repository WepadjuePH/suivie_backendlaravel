<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;

    protected $table = 'paiements';

    protected $fillable = [
        'enroulement_id',
        'code_paiement',
        'montant',
        'date_paiement',
        'mode_paiement',
        'operateur',
        'recu_bancaire_path',
        'status',
        'commentaire',
        'date_validation',
        'valide_par',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_paiement' => 'date',
        'date_validation' => 'datetime',
    ];

    /**
     * RELATIONS
     */
    public function enroulement()
    {
        return $this->belongsTo(Enroulement::class, 'enroulement_id');
    }

    public function validateur()
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    /**
     * MÉTHODES UTILITAIRES
     */
    public function estValide(): bool
    {
        return $this->status === 'valide';
    }

    public function estEnAttente(): bool
    {
        return $this->status === 'en_attente';
    }

    public function estRejete(): bool
    {
        return $this->status === 'rejete';
    }
}
