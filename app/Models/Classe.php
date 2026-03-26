<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Classe extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'filiere_id',
        'niveau_id',
        'libelle_classe',
        'capacite',
    ];

    protected $casts = [
        'capacite' => 'integer',
    ];

    public function filiere()
    {
        return $this->belongsTo(Filiere::class, 'filiere_id');
    }


    public function niveau()
    {
        return $this->belongsTo(Niveau::class, 'niveau_id');
    }
}
