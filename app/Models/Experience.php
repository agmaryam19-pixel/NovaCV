<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    // Champs autorises en insertion/mise a jour de masse.
    protected $fillable = [
        'cv_id',
        'poste',
        'entreprise',
        'date_debut',
        'date_fin',
        'en_cours',
        'description'
    ];

    public function cv()
    {
        // Cette experience appartient a un seul CV.
        return $this->belongsTo(CV::class, 'cv_id');
    }
}
