<?php

namespace App\Http\Controllers;

// هادو classes ديال validation.Validation مخصصة لإضافة وتعديل CV
use App\Http\Requests\StoreCVRequest;
use App\Http\Requests\UpdateCVRequest;

// Mail يتم إرساله بعد إنشاء CV
use App\Mail\CvCreatedMail;

use App\Models\CV;
use App\Models\Competence;
use App\Models\Experience;
use App\Models\Formation;
use App\Models\Langue;
use App\Models\Loisir;
// للتعامل مع بيانات الفورم
use Illuminate\Http\Request;
// للتحقق من المستخدم المتصل
use Illuminate\Support\Facades\Auth;
// للتعامل مع قاعدة البيانات و transactions
use Illuminate\Support\Facades\DB;
// لإرسال البريد الإلكتروني
use Illuminate\Support\Facades\Mail;
// للتعامل مع الملفات والصور
use Illuminate\Support\Facades\Storage;

class CVController extends Controller
{
    // 1) LISTE DES CV
    public function index(Request $request)
    {
        // Recherche texte libre (peut contenir plusieurs mots).
        // Recuperer le texte de recherche saisi par l'utilisateur
        $q = trim((string) $request->query('q', ''));

        $cvs = CV::query()
            ->when(!$this->isAdmin(), function ($query) {
                $query->where('user_id', Auth::id());
            })
           // اذا تحقق الشرط طبق الكود                                  
           //      //كتطبق البحث داخل CV
           // Appliquer la recherche si l'utilisateur a saisi un mot cle
            ->when($q !== '', fn ($query) => $this->applySearch($query, $q))
            ->orderByDesc('id')
            ->get();
        //// Indique que cette page affiche tous les CV
        $isMyCvs = false;
        $listRoute = route('cvs.index');
          // Envoyer les donnees a la vue
        return view('cvs.index', compact('cvs', 'q', 'isMyCvs', 'listRoute'));
    }

    // 2) FORMULAIRE AJOUT
    public function create()
    {
        return view('cvs.create');
    }

    // Liste des CV de l'utilisateur connecte
    public function myCvs(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $q = trim((string) $request->query('q', ''));

        $cvs = CV::query()
            ->where('user_id', Auth::id())
            ->when($q !== '', fn ($query) => $this->applySearch($query, $q))
            ->orderByDesc('id')
            ->get();

        $isMyCvs = true;  // Cette page affiche les CV personnels de l'utilisateur
        $listRoute = route('cvs.my');

        return view('cvs.index', compact('cvs', 'q', 'isMyCvs', 'listRoute'));
    }


    // Liste CV de l'utilisateur via procedure stockee
    public function myCvsProcedure()
    {
        // Route reservee admin: lecture via procedure stockee SQL.
        if (!$this->isAdmin()) {
            return redirect('/cvs')->with('error', __('messages.admin_only'));
        }

        $userId = 0;
        // Appeler la procedure stockee SQL
        $rows = DB::select('CALL get_cv_count_per_user(?)', [$userId]);

        $totalCvs = 0;
        foreach ($rows as $row) {
            $totalCvs += (int) $row->total_cvs;
        }

        return view('cvs.procedure', compact('rows', 'userId', 'totalCvs'));
    }

    // 3) ENREGISTRER CV
    // Validation des donnees avant creation du CV
    public function store(StoreCVRequest $request)
    {
        // Tout est en transaction pour eviter un CV partiellement enregistre.
        $cv = DB::transaction(function () use ($request) {
            // Recuperer les informations personnelles du CV
            $data = $this->getPersonalData($request);
            $data['user_id'] = Auth::id();
            $data['photo'] = $request->hasFile('photo')
                ? $request->file('photo')->store('photos', 'public')
                : null;

            $cv = CV::create($data);
            // Sauvegarde des sections dynamiques: formations, experiences, etc.
            $this->saveAllSections($cv, $request);

            return $cv;  // Retourner le CV cree
        });

        // Recuperer l'email pour envoyer la notification
        $email = Auth::user()?->email ?: $cv->email;
        if ($email) {
            // Notification apres creation du CV.
            // Mail::to($email)->send(new CvCreatedMail($cv));
        }

        return redirect('/cvs/' . $cv->id); // Redirection vers la page detail du CV
    }

    // 4) DETAIL CV
    public function show($id)
    {
        // Recuperer le CV avec toutes ses sections
        $cv = $this->getCvWithSections($id);

        if (!$this->hasAccess($cv)) {
            return redirect('/cvs')->with('error', __('messages.access_denied_not_owner'));
        }

        return view('cvs.show', compact('cv'));
    }


    // 5) FORMULAIRE MODIFIER
    public function edit($id)
    {
        $cv = CV::with(['formations', 'experiences', 'competences', 'langues', 'loisirs'])->findOrFail($id);

        if (!$this->hasAccess($cv))  //غير owner أو admin يقدرو يعدلو
    {
            return redirect('/cvs')->with('error', __('messages.access_denied_edit'));
        }

        return view('cvs.edit', compact('cv'));
    }

    // 6) METTRE A JOUR CV
    // Validation des donnees avant modification
    public function update(UpdateCVRequest $request, $id) 
    {
        $cv = CV::findOrFail($id);

        if (!$this->hasAccess($cv)) {
            return redirect('/cvs')->with('error', __('messages.access_denied_edit'));
        }

        // Transaction pour garantir l'integrite des donnees
        DB::transaction(function () use ($request, $cv) {
            $data = $this->getPersonalData($request);

            // Verifier si une nouvelle photo a ete envoyee
            if ($request->hasFile('photo')) {
                if ($cv->photo) {
                    // Supprimer l'ancienne photo
                    Storage::disk('public')->delete($cv->photo);
                }
                // Sauvegarder la nouvelle photo
                $data['photo'] = $request->file('photo')->store('photos', 'public');
            }

            $cv->update($data);

            // Strategie simple et fiable: on supprime puis on recree les sections.
            $cv->formations()->delete();
            $cv->experiences()->delete();
            $cv->competences()->delete();
            $cv->langues()->delete();
            $cv->loisirs()->delete();

            // Reenregistrer les nouvelles sections
            $this->saveAllSections($cv, $request);
        });

        return redirect('/cvs/' . $cv->id);
    }

    // 7) SUPPRIMER CV
    public function destroy($id)
    {
        $cv = CV::findOrFail($id);

        if (!$this->hasAccess($cv)) {
            return redirect('/cvs')->with('error', __('messages.access_denied_delete'));
        }

        if ($cv->photo) {
            Storage::disk('public')->delete($cv->photo);
        }

        $cv->delete();

        return redirect('/cvs');
    }

    // ----- METHODES PRIVEES SIMPLES -----

    // Recuperer un CV avec toutes ses relations
    private function getCvWithSections($id): CV
    {
        // Eager loading pour eviter le N+1 et trier les dates.
        return CV::with([
            // Trier les formations par date decroissante
            'formations' => fn ($q) => $q->orderBy('date_debut', 'desc'),
            'experiences' => fn ($q) => $q->orderBy('date_debut', 'desc'),
            'competences',
            'langues',
            'loisirs',
        ])->findOrFail($id);
    }

    //Cette fonction permet de centraliser les informations personnelles afin d’eviter
    //  la duplication du code dans les fonctions store et update.
    private function getPersonalData(Request $request): array
    {
        // Extraction centralisee des champs "infos personnelles".
        return [
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'titre' => $request->titre,
            'date_naissance' => $request->date_naissance,
            'adresse' => $request->adresse,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'profil' => $request->profil,
        ];
    }

    // Sauvegarder toutes les sections du CV
    private function saveAllSections(CV $cv, Request $request): void
    {
        // Chaque section est enregistree separement pour garder le code lisible.
        $this->saveFormations($cv, $request->input('formations', []));
        //جيب formations وإذا ماكايناش رجع array فارغة
        $this->saveExperiences($cv, $request->input('experiences', []));
        $this->saveCompetences($cv, $request->input('competences', []));
        $this->saveLangues($cv, $request->input('langues', []));
        $this->saveLoisirs($cv, $request->input('loisirs', []));
    }

    private function saveFormations(CV $cv, array $formations): void
    {
        // Parcourir toutes les formations du formulaire
        foreach ($formations as $f) {
            // On ignore les lignes vides du formulaire dynamique.
            if (!empty($f['diplome']) || !empty($f['etablissement']) || !empty($f['date_debut']) || !empty($f['description'])) {
                // Associer la formation au CV
                Formation::create([
                    'cv_id' => $cv->id,
                    // Utiliser null si la valeur est absente
                    'diplome' => $f['diplome'] ?? null,
                    'etablissement' => $f['etablissement'] ?? null,
                    'date_debut' => $f['date_debut'] ?? null,
                    // Si la formation est en cours, date_fin devient null
                    'date_fin' => !empty($f['en_cours']) ? null : ($f['date_fin'] ?? null),
                    'en_cours' => !empty($f['en_cours']),
                    'description' => $f['description'] ?? null,
                ]);
            }
        }
    }

    private function saveExperiences(CV $cv, array $experiences): void
    {
        foreach ($experiences as $e) {
            // On ignore les lignes vides du formulaire dynamique.
            if (!empty($e['poste']) || !empty($e['entreprise']) || !empty($e['date_debut']) || !empty($e['description'])) {
                Experience::create([
                    'cv_id' => $cv->id,
                    'poste' => $e['poste'] ?? null,
                    'entreprise' => $e['entreprise'] ?? null,
                    'date_debut' => $e['date_debut'] ?? null,
                    'date_fin' => !empty($e['en_cours']) ? null : ($e['date_fin'] ?? null),
                    'en_cours' => !empty($e['en_cours']),
                    'description' => $e['description'] ?? null,
                ]);
            }
        }
    }

    private function saveCompetences(CV $cv, array $competences): void
    {
        foreach ($competences as $c) {
            if (!empty($c['nom_competence']) || !empty($c['niveau'])) {
                Competence::create([
                    'cv_id' => $cv->id,
                    'nom_competence' => $c['nom_competence'] ?? null,
                    'niveau' => $c['niveau'] ?? null,
                ]);
            }
        }
    }

    private function saveLangues(CV $cv, array $langues): void
    {
        foreach ($langues as $l) {
            if (!empty($l['nom_langue']) || !empty($l['niveau'])) {
                Langue::create([
                    'cv_id' => $cv->id,
                    'nom_langue' => $l['nom_langue'] ?? null,
                    'niveau' => $l['niveau'] ?? null,
                ]);
            }
        }
    }

    private function saveLoisirs(CV $cv, array $loisirs): void
    {
        foreach ($loisirs as $l) {
            if (!empty($l['nom_loisir'])) {
                Loisir::create([
                    'cv_id' => $cv->id,
                    'nom_loisir' => $l['nom_loisir'],
                ]);
            }
        }
    }

    private function isAdmin(): bool
    {
        // Regle commune d'autorisation admin.
        // Verifier si l'utilisateur est administrateur
        return Auth::check() && Auth::user()->role === 'admin';
    }

    private function hasAccess(CV $cv): bool
    {
        return $this->isAdmin() || $cv->user_id === Auth::id();
    }

    //La fonction applySearch permet une recherche multi-mots dans les informations du CV ainsi que dans 
    // les relations associees comme les competences et experiences.
    private function applySearch($query, string $q): void
    {
        // Recherche multi-mots: chaque mot doit matcher au moins un champ.
        // Diviser la recherche en plusieurs mots
        $terms = preg_split('/\s+/', $q, -1, PREG_SPLIT_NO_EMPTY);

        // Parcourir chaque mot de recherche
        foreach ($terms as $term) {
            $like = '%' . $term . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('nom', 'like', $like)
                    ->orWhere('prenom', 'like', $like)
                    ->orWhere('titre', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('telephone', 'like', $like)
                    // Rechercher dans les relations du CV
                    ->orWhereHas('competences', fn ($q) => $q->where('nom_competence', 'like', $like))
                    ->orWhereHas('experiences', fn ($q) => $q->where('poste', 'like', $like)->orWhere('entreprise', 'like', $like))
                    ->orWhereHas('formations', fn ($q) => $q->where('diplome', 'like', $like)->orWhere('etablissement', 'like', $like))
                    ->orWhereHas('langues', fn ($q) => $q->where('nom_langue', 'like', $like));
            });
        }
    }
}
