<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CV;
use Illuminate\Support\Facades\Auth;

class CvApiController extends Controller
{
    private const WITH_RELATIONS = ['formations', 'experiences', 'competences', 'langues', 'loisirs'];

    // GET /api/cvs
    // Les administrateurs voient tous les CV; les utilisateurs voient les leurs.
    public function index()
    {
        $query = CV::with(self::WITH_RELATIONS);

        if (!$this->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        $cvs = $query
            ->orderByDesc('id')
            ->get()
            ->map(fn (CV $cv) => $this->formatCv($cv));

        return response()->json([
            'success' => true,
            'data' => $cvs,
        ], 200);
    }

    // GET /api/cvs/{id}
    // Retourne le CV uniquement à son propriétaire ou à un administrateur.
    public function show($id)
    {
        $cv = CV::with(self::WITH_RELATIONS)->find($id);

        if (!$cv || (!$this->isAdmin() && $cv->user_id !== Auth::id())) {
            return response()->json([
                'success' => false,
                'message' => 'CV introuvable.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->formatCv($cv),
        ], 200);
    }

    private function formatCv(CV $cv): array
    {
        return [
            'id' => $cv->id,
            'informations_personnelles' => [
                'nom' => $cv->nom,
                'prenom' => $cv->prenom,
                'titre' => $cv->titre,
                'date_naissance' => $cv->date_naissance,
                'adresse' => $cv->adresse,
                'email' => $cv->email,
                'telephone' => $cv->telephone,
                'profil' => $cv->profil,
                'photo' => $cv->photo,
            ],
            'formations' => $cv->formations->map(fn ($formation) => [
                'id' => $formation->id,
                'diplome' => $formation->diplome,
                'etablissement' => $formation->etablissement,
                'date_debut' => $formation->date_debut,
                'date_fin' => $formation->date_fin,
                'en_cours' => $formation->en_cours,
                'description' => $formation->description,
            ])->values(),
            'experiences' => $cv->experiences->map(fn ($experience) => [
                'id' => $experience->id,
                'poste' => $experience->poste,
                'entreprise' => $experience->entreprise,
                'date_debut' => $experience->date_debut,
                'date_fin' => $experience->date_fin,
                'en_cours' => $experience->en_cours,
                'description' => $experience->description,
            ])->values(),
            'competences' => $cv->competences->map(fn ($competence) => [
                'id' => $competence->id,
                'nom_competence' => $competence->nom_competence,
                'niveau' => $competence->niveau,
            ])->values(),
            'langues' => $cv->langues->map(fn ($langue) => [
                'id' => $langue->id,
                'nom_langue' => $langue->nom_langue,
                'niveau' => $langue->niveau,
            ])->values(),
            'loisirs' => $cv->loisirs->map(fn ($loisir) => [
                'id' => $loisir->id,
                'nom_loisir' => $loisir->nom_loisir,
            ])->values(),
        ];
    }

    private function isAdmin(): bool
    {
        return Auth::user()->role === 'admin';
    }
}
