<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use App\Models\CV;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CvPdfController extends Controller
{
    // Telecharger le CV en PDF
    public function pdf($id)
    {
        //Récupération du CV complet depuis la base de données
        $cv = $this->getCvForPdf($id);

        // 2) Verification d'acces (admin ou proprietaire)
        if (!$this->hasAccess($cv)) {
            return redirect('/cvs')->with('error', __('messages.access_denied_not_owner'));
        }

        // 3) Preparer la photo (pour ne pas ralentir, on ignore les grandes images)
        $photoDataUri = null;
        //نحولو الصورة لـ base64 باش تدخل PDF
        $photoDataUri = $this->preparePhotoDataUri($cv->photo);

        // 4) Generer et telecharger le PDF
        //نحولو Blade view إلى PDF
        $pdf = Pdf::loadView('cvs.pdf', compact('cv', 'photoDataUri'));
        //تحويل الاسم إلى format صالح للملف
        $lastName = Str::slug((string) $cv->nom, '_');
        $firstName = Str::slug((string) $cv->prenom, '_');
        $fileName = trim($lastName . '_' . $firstName, '_');

        //ila kane vide n3tiwh ism iftiradi
        if ($fileName === '') {
            $fileName = 'cv_' . $cv->id;
        }
//: تحميل الملف مباشرة للمستخدم
        return $pdf->download($fileName . '.pdf');
    }

    private function hasAccess(CV $cv): bool
    {
        // Acces autorise pour admin ou proprietaire du CV.
        return $this->isAdmin() || $cv->user_id === Auth::id();
    }

    private function isAdmin(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    private function getCvForPdf(int $id): CV
    {
        // Charge toutes les sections necessaires avant rendu PDF.
        return CV::with([
            'formations' => function ($q) {
                $q->orderBy('date_debut', 'desc');
            },
            'experiences' => function ($q) {
                $q->orderBy('date_debut', 'desc');
            },
            'competences',
            'langues',
            'loisirs',
        ])->findOrFail($id);
    }

    //Cette fonction convertit une image en Data URI (base64) pour l’inclure dans un PDF
    private function preparePhotoDataUri(?string $photo): ?string
    {
        // Si GD n'est pas dispo, on n'embarque pas la photo.
        if (!function_exists('imagecreatetruecolor') || empty($photo)) {
            return null;
        }

        $photo = str_replace('\\', '/', $photo);
        if (!preg_match('#^photos/[A-Za-z0-9._-]+\\.(?:jpe?g|png)$#i', $photo)) {
            return null;
        }

        $storageRoot = realpath(storage_path('app/public/photos'));
        $fullPath = realpath(storage_path('app/public/' . $photo));

        if ($storageRoot === false || $fullPath === false || !is_file($fullPath)) {
            return null;
        }

        $rootPrefix = rtrim($storageRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $pathIsInsideStorage = DIRECTORY_SEPARATOR === '\\'
            ? strncasecmp($fullPath, $rootPrefix, strlen($rootPrefix)) === 0
            : strncmp($fullPath, $rootPrefix, strlen($rootPrefix)) === 0;

        if (!$pathIsInsideStorage || filesize($fullPath) > 1024 * 1024) {
            return null;
        }

        $image = @getimagesize($fullPath);
        if ($image === false || !in_array($image['mime'] ?? '', ['image/jpeg', 'image/png'], true)) {
            return null;
        }

        $data = file_get_contents($fullPath);
        if ($data === false) {
            return null;
        }

        return 'data:' . $image['mime'] . ';base64,' . base64_encode($data);
    }
}
