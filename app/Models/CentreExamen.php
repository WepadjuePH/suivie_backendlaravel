<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CentreExamen extends Model
{
    use HasFactory;

    protected $table = 'centres_examen';

    protected $fillable = [
        'region_id',
        'code_centre',
        'nom_centre',
        'adresse',
        'capacite',
    ];

    protected $casts = [
        'capacite' => 'integer',
    ];

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }


    public function informationsAcademiques()
    {
        return $this->hasMany(InformationAcademique::class, 'centre_examen_id');
    }
}


