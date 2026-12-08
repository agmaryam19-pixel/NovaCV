<?php

namespace App\Http\Controllers\Xml;

use App\Http\Controllers\Controller;
use App\Models\CV;
use App\Models\Competence;
use App\Models\Experience;
use App\Models\Formation;
use App\Models\Langue;
use App\Models\Loisir;
use App\Support\CvValidationRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class XmlController extends Controller
{
    // Page simple avec 2 boutons: Export XML / Import XML
    public function xmlTools()
    {
        if (!$this->isAdmin()) {
            return redirect('/cvs')->with('error', __('messages.admin_only'));
        }

        return view('cvs.xml-tools');
    }
//XML file → نحولوه CV → ندخلوه database
    // Importer un fichier XML en base de donnees
    public function importXml(Request $request)
    {
        if (!$this->isAdmin()) {
            return redirect('/cvs')->with('error', __('messages.admin_only'));
        }

        // 1) Validation du fichier
        $request->validate([
            'xml_file' => 'required|file|mimes:xml|max:2048',
            //file لازم يكون XML
            //max 2MB
        ]);


        // 2) Lire le XML sans autoriser les accès réseau depuis le document.
        $filePath = $request->file('xml_file')->getRealPath();
        $previousErrorMode = libxml_use_internal_errors(true);
        try {
            $xml = simplexml_load_file($filePath, \SimpleXMLElement::class, LIBXML_NONET);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorMode);
        }

        //nchofo wach xml valid et kibda b <cv>
        if (!$xml || !isset($xml->cv)) {
            return redirect()->route('cvs.xml.tools')->with('error', 'Fichier XML invalide.');
        }

        //باش نعرفو شحال دخل وشحال ترفض
        $imported = 0;
        $skipped = 0;

        //elach transaction : 
        //ش إلا وقع error:
//مايدخل والو نص نص ❌
//كامل ✔ يا كامل ❌

        // 3) Insertion en base (transaction)
        DB::beginTransaction();
        try {
            //كل CV ف XML كنقراوه بوحدو
            foreach ($xml->cv as $cvNode) {
        //knstkhrjo m3loumat ktmchy l <informations_personnelles>
                $info = $cvNode->informations_personnelles;
//خد nom من XML
//إذا ماكاينش →خليه فارغ
                $nom = trim((string) ($info->nom ?? $cvNode->nom ?? ''));
                $prenom = trim((string) ($info->prenom ?? $cvNode->prenom ?? ''));
                $email = trim((string) ($info->email ?? $cvNode->email ?? ''));

                // Champs obligatoires manquants
                if ($nom === '' || $prenom === '' || $email === '') {
                    $skipped++; //CV ناقص → skip
                    continue;
                }

                //نفس email = CV موجود → ما ندخلوش
                // Eviter doublon email CV
                if (CV::where('email', $email)->exists()) {
                    $skipped++;
                    continue;
                }

                $photoPath = $this->resolveImportedPhotoPath((string) ($info->photo ?? ''));

                //هنا كنحضرو data كاملة
                //// Préparer les données du CV pour validation et insertion
                $payload = [
                    'user_id' => Auth::id(),
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'titre' => (string) ($info->titre ?? $cvNode->titre ?? ''),
                    'date_naissance' => (string) ($info->date_naissance ?? ''),
                    'adresse' => (string) ($info->adresse ?? ''),
                    'email' => $email,
                    'telephone' => (string) ($info->telephone ?? $cvNode->telephone ?? ''),
                    'profil' => (string) ($info->profil ?? ''),
                    // La photo est contrôlee separement comme fichier local de confiance.
                    'photo' => null,
                    // Convertir les sections XML en tableaux PHP
                    'formations' => $this->extractFormations($cvNode->sections),
                    'experiences' => $this->extractExperiences($cvNode->sections),
                    'competences' => $this->extractCompetences($cvNode->sections),
                    'langues' => $this->extractLangues($cvNode->sections),
                    'loisirs' => $this->extractLoisirs($cvNode->sections),
                ];

                // Reutilise les memes regles/metriques de validation que le formulaire.
                $payload = CvValidationRules::cleanInput($payload); //// Nettoyer les données avant validation
                $validator = Validator::make(
                    $payload,
                    CvValidationRules::createRules(),
                    CvValidationRules::validationMessages()
                );

                if ($validator->fails()) {
                    //كيتأكد data صالحة
                    $skipped++;
                    continue;
                }
                $payload['photo'] = $photoPath;
//Créer le CV principal dans la base de données
                // Creation du CV principal en base
                $cv = CV::create([
                    'user_id' => (int) $payload['user_id'],
                    'nom' => $payload['nom'],
                    'prenom' => $payload['prenom'],
                    'titre' => $payload['titre'],
                    'date_naissance' => $payload['date_naissance'],
                    'adresse' => $payload['adresse'],
                    'email' => $payload['email'],
                    'telephone' => $payload['telephone'],
                    'profil' => $payload['profil'],
                    'photo' => $payload['photo'],
                ]);

                //// Insérer les sections liées au CV (formations, expériences, etc.)
                // 4) Import des sections liees (1 CV -> n lignes par section)
                $this->importFormations($payload['formations'], $cv->id);
                $this->importExperiences($payload['experiences'], $cv->id);
                $this->importCompetences($payload['competences'], $cv->id);
                $this->importLangues($payload['langues'], $cv->id);
                $this->importLoisirs($payload['loisirs'], $cv->id);

                $imported++;
            }
 // Valider toutes les insertions en base de données
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack(); // Annuler toutes les modifications en cas d'erreur
            throw $e;
        }

        // 5) Message final
        return redirect()->route('cvs.xml.tools')->with(
            'success',
            'Import termine: ' . $imported . ' CV importe(s), ' . $skipped . ' ignore(s).'
        );
    }

    //نخرجو CVs من database ➜ نحولوهم XML
    // Exporter tous les CV en XML complet
    public function exportXml()
    {
        if (!$this->isAdmin()) {
            return redirect('/cvs')->with('error', __('messages.admin_only'));
        }
//CV + relations
        $cvs = CV::with([
            'user',
            'formations',
            'experiences',
            'competences',
            'langues',
            'loisirs',
        ])->orderByDesc('id')->get();

        //// Create root XML element
        // Racine XML unique <cvs>.
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><cvs></cvs>');

        foreach ($cvs as $cv) {
            //إنشاء node ديال CV
            //كيخلق tag جديد: //<cv>
            $cvNode = $xml->addChild('cv');
            //// Ajouter les informations principales du CV
            $cvNode->addChild('id', (string) $cv->id);
            $cvNode->addChild('created_at', (string) $cv->created_at);
            $cvNode->addChild('updated_at', (string) $cv->updated_at);
//لقنا bloc جديد:<informations_personnelles>
            $personalNode = $cvNode->addChild('informations_personnelles');
            $personalNode->addChild('nom', (string) $cv->nom);
            $personalNode->addChild('prenom', (string) $cv->prenom);
            $personalNode->addChild('titre', (string) ($cv->titre ?? ''));
            $personalNode->addChild('date_naissance', (string) ($cv->date_naissance ?? ''));
            $personalNode->addChild('adresse', (string) ($cv->adresse ?? ''));
            $personalNode->addChild('email', (string) $cv->email);
            $personalNode->addChild('telephone', (string) $cv->telephone);
            $personalNode->addChild('profil', (string) ($cv->profil ?? ''));
            $personalNode->addChild('photo', (string) ($cv->photo ?? ''));
//كيضيف صاحب الحساب ديال CV
            $userNode = $cvNode->addChild('user');
            $userNode->addChild('id', (string) ($cv->user->id ?? ''));
            $userNode->addChild('nom', (string) ($cv->user->nom ?? ''));
            $userNode->addChild('prenom', (string) ($cv->user->prenom ?? ''));
            $userNode->addChild('email', (string) ($cv->user->email ?? ''));
//// Créer le bloc des sections (formations, expériences, etc.)
            $sectionsNode = $cvNode->addChild('sections');
//شنو وقع؟خلقنا:<formations>
            $formationsNode = $sectionsNode->addChild('formations');
            foreach ($cv->formations as $formation) {
                $f = $formationsNode->addChild('formation');
                $f->addChild('id', (string) $formation->id);
                $f->addChild('diplome', (string) ($formation->diplome ?? ''));
                $f->addChild('etablissement', (string) ($formation->etablissement ?? ''));
                $f->addChild('date_debut', (string) ($formation->date_debut ?? ''));
                $f->addChild('date_fin', (string) ($formation->date_fin ?? ''));
                $f->addChild('en_cours', (string) ($formation->en_cours ?? 0));
                $f->addChild('description', (string) ($formation->description ?? ''));
            }

            $experiencesNode = $sectionsNode->addChild('experiences');
            foreach ($cv->experiences as $experience) {
                $e = $experiencesNode->addChild('experience');
                $e->addChild('id', (string) $experience->id);
                $e->addChild('poste', (string) ($experience->poste ?? ''));
                $e->addChild('entreprise', (string) ($experience->entreprise ?? ''));
                $e->addChild('date_debut', (string) ($experience->date_debut ?? ''));
                $e->addChild('date_fin', (string) ($experience->date_fin ?? ''));
                $e->addChild('en_cours', (string) ($experience->en_cours ?? 0));
                $e->addChild('description', (string) ($experience->description ?? ''));
            }

            $competencesNode = $sectionsNode->addChild('competences');
            foreach ($cv->competences as $competence) {
                $c = $competencesNode->addChild('competence');
                $c->addChild('id', (string) $competence->id);
                $c->addChild('nom_competence', (string) ($competence->nom_competence ?? ''));
                $c->addChild('niveau', (string) ($competence->niveau ?? ''));
            }

            $languesNode = $sectionsNode->addChild('langues');
            foreach ($cv->langues as $langue) {
                $l = $languesNode->addChild('langue');
                $l->addChild('id', (string) $langue->id);
                $l->addChild('nom_langue', (string) ($langue->nom_langue ?? ''));
                $l->addChild('niveau', (string) ($langue->niveau ?? ''));
            }

            $loisirsNode = $sectionsNode->addChild('loisirs');
            foreach ($cv->loisirs as $loisir) {
                $l = $loisirsNode->addChild('loisir');
                $l->addChild('id', (string) $loisir->id);
                $l->addChild('nom_loisir', (string) ($loisir->nom_loisir ?? ''));
            }
        }

        // Construire le XML formaté sans conserver de copie sur le serveur.
        $fileName = 'cvs_export_' . date('Ymd_His') . '.xml';
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;
        $sourceXml = $xml->asXML();

        if ($sourceXml === false || !$dom->loadXML($sourceXml)) {
            throw new \RuntimeException('Unable to format the CV export as XML.');
        }

        $xmlContent = $dom->saveXML();
        if ($xmlContent === false) {
            throw new \RuntimeException('Unable to serialize the CV export as XML.');
        }

        return response()->streamDownload(
            static function () use ($xmlContent): void {
                echo $xmlContent;
            },
            $fileName,
            ['Content-Type' => 'application/xml; charset=UTF-8']
        );
    }

//كنقراو formations من XML وندخلوهم DB
    private function importFormations(array $formations, int $cvId): void
    {
        // Ignorer les formations vides
        foreach ($formations as $f) {
            if (($f['diplome'] ?? '') === '' && ($f['etablissement'] ?? '') === '') {
                continue;
            }

            Formation::create([
                'cv_id' => $cvId,
                'diplome' => $f['diplome'] ?? '',
                'etablissement' => $f['etablissement'] ?? '',
                'date_debut' => $f['date_debut'] ?? null,
                'date_fin' => $f['date_fin'] ?? null,
                'en_cours' => !empty($f['en_cours']) ? 1 : 0,
                'description' => $f['description'] ?? '',
            ]);
        }
    }

    private function importExperiences(array $experiences, int $cvId): void
    {
        foreach ($experiences as $e) {
            if (($e['poste'] ?? '') === '' && ($e['entreprise'] ?? '') === '') {
                continue;
            }

            Experience::create([
                'cv_id' => $cvId,
                'poste' => $e['poste'] ?? '',
                'entreprise' => $e['entreprise'] ?? '',
                'date_debut' => $e['date_debut'] ?? null,
                'date_fin' => $e['date_fin'] ?? null,
                'en_cours' => !empty($e['en_cours']) ? 1 : 0,
                'description' => $e['description'] ?? '',
            ]);
        }
    }

    private function importCompetences(array $competences, int $cvId): void
    {
        foreach ($competences as $c) {
            if (($c['nom_competence'] ?? '') === '') {
                continue;
            }

            Competence::create([
                'cv_id' => $cvId,
                'nom_competence' => $c['nom_competence'] ?? '',
                'niveau' => $c['niveau'] ?? 'Debutant',
            ]);
        }
    }

    private function importLangues(array $langues, int $cvId): void
    {
        foreach ($langues as $l) {
            if (($l['nom_langue'] ?? '') === '') {
                continue;
            }

            Langue::create([
                'cv_id' => $cvId,
                'nom_langue' => $l['nom_langue'] ?? '',
                'niveau' => $l['niveau'] ?? 'Debutant',
            ]);
        }
    }

    private function importLoisirs(array $loisirs, int $cvId): void
    {
        foreach ($loisirs as $l) {
            if (($l['nom_loisir'] ?? '') === '') {
                continue;
            }

            Loisir::create([
                'cv_id' => $cvId,
                'nom_loisir' => $l['nom_loisir'] ?? '',
            ]);
        }
    }

    //كنقراو XML ونحولوه ل array باش نستعملوه ف Laravel
    private function extractFormations($sections): array
    {
        // Convertit <sections><formations>...</formations></sections> en tableau PHP.
        $rows = [];
        if (!$sections || !$sections->formations) {
            return $rows; // Vérifier si les formations existent dans le XML
        }
        foreach ($sections->formations->formation as $f) { //حويل كل formation ل array
            $rows[] = [
                'diplome' => (string) ($f->diplome ?? ''),
                'etablissement' => (string) ($f->etablissement ?? ''),
                'date_debut' => (string) ($f->date_debut ?? ''),
                'date_fin' => (string) ($f->date_fin ?? ''),
                // Convertir en_cours en valeur binaire (1 ou 0)
                'en_cours' => ((string) ($f->en_cours ?? '0') === '1') ? 1 : 0,
                'description' => (string) ($f->description ?? ''),
            ];
        }
        return $rows;
    }

    private function extractExperiences($sections): array
    {
        // Convertit les experiences XML en tableau PHP.
        $rows = [];
        if (!$sections || !$sections->experiences) {
            return $rows;
        }
        foreach ($sections->experiences->experience as $e) {
            $rows[] = [
                'poste' => (string) ($e->poste ?? ''),
                'entreprise' => (string) ($e->entreprise ?? ''),
                'date_debut' => (string) ($e->date_debut ?? ''),
                'date_fin' => (string) ($e->date_fin ?? ''),
                'en_cours' => ((string) ($e->en_cours ?? '0') === '1') ? 1 : 0,
                'description' => (string) ($e->description ?? ''),
            ];
        }
        return $rows;
    }

    private function extractCompetences($sections): array
    {
        // Convertit les competences XML en tableau PHP.
        $rows = [];
        if (!$sections || !$sections->competences) {
            return $rows;
        }
        foreach ($sections->competences->competence as $c) {
            $rows[] = [
                'nom_competence' => (string) ($c->nom_competence ?? ''),
                'niveau' => (string) ($c->niveau ?? ''),
            ];
        }
        return $rows;
    }

    private function extractLangues($sections): array
    {
        // Convertit les langues XML en tableau PHP.
        $rows = [];
        if (!$sections || !$sections->langues) {
            return $rows;
        }
        foreach ($sections->langues->langue as $l) {
            $rows[] = [
                'nom_langue' => (string) ($l->nom_langue ?? ''),
                'niveau' => (string) ($l->niveau ?? ''),
            ];
        }
        return $rows;
    }

    private function extractLoisirs($sections): array
    {
        // Convertit les loisirs XML en tableau PHP.
        $rows = [];
        if (!$sections || !$sections->loisirs) {
            return $rows;
        }
        foreach ($sections->loisirs->loisir as $l) {
            $rows[] = [
                'nom_loisir' => (string) ($l->nom_loisir ?? ''),
            ];
        }
        return $rows;
    }

    private function resolveImportedPhotoPath(string $photo): ?string
    {
        $photo = str_replace('\\', '/', trim($photo));

        if ($photo === '' || !preg_match('#^photos/[A-Za-z0-9._-]+\\.(?:jpe?g|png)$#i', $photo)) {
            return null;
        }

        $storageRoot = realpath(storage_path('app/public/photos'));
        $photoPath = realpath(storage_path('app/public/' . $photo));

        if ($storageRoot === false || $photoPath === false || !is_file($photoPath)) {
            return null;
        }

        $rootPrefix = rtrim($storageRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $pathIsInsideStorage = DIRECTORY_SEPARATOR === '\\'
            ? strncasecmp($photoPath, $rootPrefix, strlen($rootPrefix)) === 0
            : strncmp($photoPath, $rootPrefix, strlen($rootPrefix)) === 0;

        if (!$pathIsInsideStorage || filesize($photoPath) > 2 * 1024 * 1024) {
            return null;
        }

        $image = @getimagesize($photoPath);
        if ($image === false || !in_array($image['mime'] ?? '', ['image/jpeg', 'image/png'], true)) {
            return null;
        }

        return $photo;
    }

    private function isAdmin(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }
}
