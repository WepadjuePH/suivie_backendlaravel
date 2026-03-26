<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Departement extends Model
{
    use HasFactory;

    protected $table = 'departements';

    protected $fillable = [
        'code_departement',
        'nom_departement',
        'description',
    ];

    public function filieres()
    {
        return $this->hasMany(Filiere::class, 'departement_id');
    }
}

