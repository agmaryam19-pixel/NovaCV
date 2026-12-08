<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\CV;
use App\Models\Formation;
use App\Models\Experience;
use App\Models\Competence;
use App\Models\Langue;
use App\Models\Loisir;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $adminPassword = Str::random(48);
        $user = User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'nom' => 'Admin',
                'prenom' => 'Systeme',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ]
        );

        if ($user->wasRecentlyCreated && $this->command) {
            $this->command->warn('Admin account created. Email: admin@test.com');
            $this->command->warn('Generated password (shown once): ' . $adminPassword);
        }

        // 5 CV pour cet utilisateur
        $cvs = CV::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);

        // Sections liees a chaque CV
        foreach ($cvs as $cv) {
            Formation::factory()->count(rand(1, 3))->create(['cv_id' => $cv->id]);
            Experience::factory()->count(rand(1, 3))->create(['cv_id' => $cv->id]);

            // Competences uniques par CV
            $competences = ['HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel', 'SQL', 'Git', 'Linux'];
            shuffle($competences);
            $niveaux = ['Debutant', 'Intermediaire', 'Avance', 'Expert'];
            $nbCompetences = rand(2, 5);
            for ($i = 0; $i < $nbCompetences; $i++) {
                Competence::create([
                    'cv_id' => $cv->id,
                    'nom_competence' => $competences[$i],
                    'niveau' => $niveaux[array_rand($niveaux)],
                ]);
            }

            // Langues uniques par CV
            $langues = ['Francais', 'Anglais', 'Arabe'];
            shuffle($langues);
            $nbLangues = rand(1, count($langues));
            for ($i = 0; $i < $nbLangues; $i++) {
                Langue::create([
                    'cv_id' => $cv->id,
                    'nom_langue' => $langues[$i],
                    'niveau' => $niveaux[array_rand($niveaux)],
                ]);
            }

            // Loisirs uniques par CV
            $loisirs = ['Sport', 'Lecture', 'Musique', 'Voyage', 'Cinema', 'Jeux video'];
            shuffle($loisirs);
            $nbLoisirs = rand(1, 3);
            for ($i = 0; $i < $nbLoisirs; $i++) {
                Loisir::create([
                    'cv_id' => $cv->id,
                    'nom_loisir' => $loisirs[$i],
                ]);
            }
        }
    }
}
