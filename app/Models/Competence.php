<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competence extends Model
{
    use HasFactory;

    // Champs autorises en insertion/mise a jour de masse.
    protected $fillable = [
        'cv_id',
        'nom_competence',
        'niveau'
    ];

    public function cv()
    {
        // Cette competence appartient a un seul CV.
        return $this->belongsTo(CV::class);
    }
}
