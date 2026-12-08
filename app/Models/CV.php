<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CV extends Model

{
    use HasFactory;

    // Table explicite (par clarte).
    protected $table = 'cvs';

    // Champs autorises en insertion/mise a jour de masse.
    protected $fillable = [
        'user_id',
        'photo',
        'nom',
        'prenom',
        'titre',
        'date_naissance',
        'adresse',
        'email',
        'telephone',
        'profil'
    ];

    public function user()
    {
        // Un CV appartient a un utilisateur.
        return $this->belongsTo(User::class);
    }

    public function formations()
    {
        // Un CV contient plusieurs formations.
        return $this->hasMany(Formation::class, 'cv_id');
    }

    public function experiences()
    {
        // Un CV contient plusieurs experiences.
        return $this->hasMany(Experience::class, 'cv_id');
    }

    public function competences()
    {
        // Un CV contient plusieurs competences.
        return $this->hasMany(Competence::class, 'cv_id');
    }

    public function langues()
    {
        // Un CV contient plusieurs langues.
        return $this->hasMany(Langue::class, 'cv_id');
    }

    public function loisirs()
    {
        // Un CV contient plusieurs loisirs.
        return $this->hasMany(Loisir::class, 'cv_id');
    }

}
