<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformationAcademique extends Model
{
    use HasFactory;

    protected $table = 'informations_academiques';

    protected $fillable = [
        'candidat_id',
        'filiere_id',
        'diplome_admission',
        'mention',
        'annee_diplome',
        'etablissement_origine',
        'centre_examen_id',
        'centre_depot_id',
        'observations',
    ];

    protected $casts = [
        'annee_diplome' => 'integer',
    ];

    /**
     * RELATIONS
     */
    public function candidat()
    {
        return $this->belongsTo(Candidat::class, 'candidat_id');
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class, 'filiere_id');
    }

    public function centreExamen()
    {
        return $this->belongsTo(CentreExamen::class, 'centre_examen_id');
    }

    public function centreDepot()
    {
        return $this->belongsTo(CentreDepot::class, 'centre_depot_id');
    }
}
