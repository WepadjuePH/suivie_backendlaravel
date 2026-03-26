<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Region
 * Représente les régions du Cameroun
 */
class Region extends Model
{
    use HasFactory;
    protected $table = 'regions';
    protected $fillable = [
        'code_region',
        'nom_region',
        'chef_lieu'
    ];
    public function centresExamen()
    {
        return $this->hasMany(CentreExamen::class, 'region_id');
    }

    public function centresDepot()
    {
        return $this->hasMany(CentreDepot::class, 'region_id');
    }
}

