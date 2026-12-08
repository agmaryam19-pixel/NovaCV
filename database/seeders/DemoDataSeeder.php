<?php

namespace Database\Seeders;

use App\Models\Competence;
use App\Models\CV;
use App\Models\Experience;
use App\Models\Formation;
use App\Models\Langue;
use App\Models\Loisir;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $connection = config('database.connections.mysql');
        $isLocalApplicationDatabase = app()->environment('local')
            && config('database.default') === 'mysql'
            && ($connection['host'] ?? null) === '127.0.0.1'
            && (string) ($connection['port'] ?? '') === '3307'
            && ($connection['database'] ?? null) === 'gestion_cv';

        if (!$isLocalApplicationDatabase) {
            throw new RuntimeException(
                'Demo data seeding is restricted to the local gestion_cv database on 127.0.0.1:3307.'
            );
        }

        $createdUsers = 0;
        $createdCvs = 0;

        DB::transaction(function () use (&$createdUsers, &$createdCvs): void {
            for ($userNumber = 1; $userNumber <= 8; $userNumber++) {
                $email = sprintf('demo.user.%02d@novacv-demo.invalid', $userNumber);
                $user = User::where('email', $email)->first();

                if (!$user) {
                    $user = User::factory()->create([
                        'nom' => fake('fr_FR')->lastName(),
                        'prenom' => fake('fr_FR')->firstName(),
                        'email' => $email,
                        'password' => Hash::make(Str::random(48)),
                        'email_verified_at' => null,
                        'role' => 'user',
                    ]);
                    $createdUsers++;
                } elseif ($user->role !== 'user') {
                    throw new RuntimeException("The reserved demo account {$email} is not a standard user.");
                }

                for ($cvNumber = 1; $cvNumber <= 2; $cvNumber++) {
                    $cvEmail = sprintf(
                        'demo.cv.%02d.%02d@novacv-demo.invalid',
                        $userNumber,
                        $cvNumber
                    );

                    if (CV::where('email', $cvEmail)->exists()) {
                        continue;
                    }

                    $createdAt = now()->subDays(($userNumber * 3 + $cvNumber * 5) % 29);
                    $cv = CV::factory()->create([
                        'user_id' => $user->id,
                        'email' => $cvEmail,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);
                    $createdCvs++;

                    Formation::factory()->count(2)->create(['cv_id' => $cv->id]);
                    Experience::factory()->count(2)->create(['cv_id' => $cv->id]);

                    foreach (['Communication', 'Gestion de projet', 'Microsoft Office', 'Travail en equipe'] as $skill) {
                        Competence::factory()->create([
                            'cv_id' => $cv->id,
                            'nom_competence' => $skill,
                        ]);
                    }

                    foreach (['Francais', 'Anglais', 'Arabe'] as $language) {
                        Langue::factory()->create([
                            'cv_id' => $cv->id,
                            'nom_langue' => $language,
                        ]);
                    }

                    foreach (['Lecture', 'Sport', 'Voyage'] as $hobby) {
                        Loisir::factory()->create([
                            'cv_id' => $cv->id,
                            'nom_loisir' => $hobby,
                        ]);
                    }
                }
            }
        });

        $this->command?->info("Demo data ready: {$createdUsers} users and {$createdCvs} CVs added.");
        $this->command?->comment('Demo accounts use reserved .invalid email addresses and random passwords.');
    }
}
