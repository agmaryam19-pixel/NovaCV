<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loisir extends Model
{
    use HasFactory;

    // Champs autorises en insertion/mise a jour de masse.
    protected $fillable = [
        'cv_id',
        'nom_loisir'
    ];

    public function cv()
    {
        // Ce loisir appartient a un seul CV.
        return $this->belongsTo(CV::class, 'cv_id');
    }
}
