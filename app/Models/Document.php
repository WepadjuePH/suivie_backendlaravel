<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory;

    protected $table = 'documents';

    protected $fillable = [
        'candidat_id',
        'type_document',
        'nom_fichier',
        'chemin_fichier',
        'taille_fichier',
        'type_mime',
        'date_upload',
        'status_validation',
        'commentaire',
    ];

    protected $casts = [
        'date_upload' => 'datetime',
        'taille_fichier' => 'integer',
    ];

    /**
     * RELATIONS
     */
    public function candidat()
    {
        return $this->belongsTo(Candidat::class, 'candidat_id');
    }

    /**
     * MÉTHODES UTILITAIRES
     */
    public function getUrlAttribute(): string
    {
        return Storage::url($this->chemin_fichier);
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

    public function doitEtreRemplace(): bool
    {
        return $this->status_validation === 'a_remplacer';
    }
}
