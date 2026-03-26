<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    use HasFactory;

    protected $table = 'filieres';

    protected $fillable = [
        'departement_id',
        'code_filiere',
        'libelle_filiere',
        'description_filiere',
    ];

    public function departement()
    {
        return $this->belongsTo(Departement::class, 'departement_id');
    }


    public function classes()
    {
        return $this->hasMany(Classe::class, 'filiere_id');
    }


    public function informationsAcademiques()
    {
        return $this->hasMany(InformationAcademique::class, 'filiere_id');
    }
}

