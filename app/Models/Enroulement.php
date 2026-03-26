<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enroulement extends Model
{
    use HasFactory;

    protected $table = 'enroulements';

    protected $fillable = [
        'candidat_id',
        'concours_id',
        'numero_inscription',
        'code_paiement',
        'date_enroulement',
        'qr_code_path',
        'fiche_pdf_path',
        'code_candidat',
        'status_validation',
        'commentaire_admin',
        'date_validation',
    ];

    protected $casts = [
        'date_enroulement' => 'datetime',
        'date_validation' => 'datetime',
    ];

    /**
     * RELATIONS
     */
    public function candidat()
    {
        return $this->belongsTo(Candidat::class, 'candidat_id');
    }

    public function concours()
    {
        return $this->belongsTo(Concours::class, 'concours_id');
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class, 'enroulement_id');
    }

    /**
     * MÉTHODES UTILITAIRES
     */
    public static function genererNumeroInscription(): string
    {
        // Format : AM + 4 chiffres (ex: AM9356)
        $prefix = 'AM';
        $numero = str_pad(random_int(1, 9999), 4, '0', STR_PAD_LEFT);

        while (self::where('numero_inscription', $prefix . $numero)->exists()) {
            $numero = str_pad(random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        }

        return $prefix . $numero;
    }

    public static function genererCodeCandidat(): string
    {
        // Format : 6 chiffres (ex: 024500)
        $code = str_pad(random_int(1, 999999), 6, '0', STR_PAD_LEFT);

        while (self::where('code_candidat', $code)->exists()) {
            $code = str_pad(random_int(1, 999999), 6, '0', STR_PAD_LEFT);
        }

        return $code;
    }

    public function estValide(): bool
    {
        return $this->status_validation === 'valide';
    }

    public function estEnAttente(): bool
    {
        return $this->status_validation === 'en_attente';
    }

    public function estRejete(): bool
    {
        return $this->status_validation === 'rejete';
    }
}
