<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class CentreDepot extends Model
{
    use HasFactory;

    protected $table = 'centres_depot';

    protected $fillable = [
        'region_id',
        'nom_centre',
        'adresse',
        'horaires',
        'telephone',
    ];


    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    public function informationsAcademiques()
    {
        return $this->hasMany(InformationAcademique::class, 'centre_depot_id');
    }
}
