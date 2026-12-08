<?php

use App\Http\Controllers\CVController;
use App\Http\Controllers\Pdf\CvPdfController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Trigger\LogController;
use App\Http\Controllers\Xml\XmlController;
use App\Models\CV;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::view('/', 'welcome')->name('home');

// CV details contain personal information and require an authenticated account.
Route::get('/cvs', [CVController::class, 'index'])
    ->middleware('auth')
    ->name('cvs.index');
Route::get('/cvs/{id}', [CVController::class, 'show'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('cvs.show');

Route::get('/language/{locale}', function (Request $request, string $locale) {
    $allowedLocales = ['fr', 'en'];
    $locale = in_array($locale, $allowedLocales, true) ? $locale : 'fr';

    $request->session()->put('locale', $locale);
    $request->session()->save();
    App::setLocale($locale);

    return redirect()
        ->back()
        ->cookie('locale', $locale, 60 * 24 * 365, '/');
})->whereIn('locale', ['fr', 'en'])->name('language.switch');

// Compatibilite avec les anciennes routes utilisees dans certains liens.
Route::get('/language/fr', function () {
    return redirect()->route('language.switch', ['locale' => 'fr']);
})->name('language.fr');

Route::get('/language/en', function () {
    return redirect()->route('language.switch', ['locale' => 'en']);
})->name('language.en');

// Authentifie
Route::middleware('auth')->group(function () {
    // Admin pages
    Route::get('/dashboard', function () {
        if (Auth::user()->role !== 'admin') {
            return redirect('/cvs')->with('error', __('messages.admin_only'));
        }

        return view('dashboard', [
            'totalCvs' => CV::count(),
            'totalUsers' => User::count(),
            'monthlyCvs' => CV::where('created_at', '>=', now()->startOfMonth())->count(),
            'recentCvs' => CV::with('user')->latest('created_at')->take(5)->get(),
        ]);
    })->name('dashboard');

//sa c'est logique de graphe 
    Route::get('/dashboard/graphes', function () {
        if (Auth::user()->role !== 'admin') {
            return redirect('/cvs')->with('error', __('messages.admin_only'));
        }
         //requpere user et calculer nbr cv pour chque user 
        $users = User::withCount('cvs')
            ->having('cvs_count', '>', 0) //=> juste user qui'est cv
            ->orderByDesc('cvs_count')   // li endo cv ktar iji howa lwl
            ->get();
//Bar Chart
       //كنمشيو على كل user باش نصاوبو labels
        $chartLabels = $users->map(function ($user) {
            return trim($user->nom . ' ' . $user->prenom); //كنجمعو:nom + prenom

        })->toArray(); //نحولوها من collection → array

        $chartValues = $users->pluck('cvs_count')->toArray();//كنجيبو غير العدد ديال CVs
        $totalCvs = array_sum($chartValues); //كنجمعو كل CVs
//Line chart
        $rowsByDate = CV::selectRaw('DATE(created_at) as jour, COUNT(*) as total')
            ->groupBy('jour') //جمع CVs حسب كل يوم
            ->orderBy('jour')
            ->get();

        $dateLabels = $rowsByDate->pluck('jour')->toArray(); //كنجيبو غير التواريخ
        $dateValues = $rowsByDate->pluck('total')->toArray(); //عدد CVs لكل يوم
       //إرسال data للview
        return view('admin.graphs', [
            'chartLabels' => $chartLabels, //أسماء users → bar chart + pie chart
            'chartValues' => $chartValues,//عدد CVs لكل user
            'dateLabels' => $dateLabels,//تواريخ line chart
            'dateValues' => $dateValues, //عدد CVs حسب الأيام
            'totalCvs' => $totalCvs,
        ]);
    })->name('admin.graphs');


    // CV
    Route::get('/cvs/create', [CVController::class, 'create'])->name('cvs.create');
    Route::get('/mes-cvs', [CVController::class, 'myCvs'])->name('cvs.my');
    Route::get('/cvs-procedure', [CVController::class, 'myCvsProcedure'])->name('cvs.procedure');
    Route::post('/cvs/store', [CVController::class, 'store'])->name('cvs.store');
    Route::get('/cvs/{id}/pdf', [CvPdfController::class, 'pdf'])->whereNumber('id')->name('cvs.pdf');
    Route::get('/cvs-export-xml', [XmlController::class, 'exportXml'])->name('cvs.export.xml');
    Route::get('/cvs-xml', [XmlController::class, 'xmlTools'])->name('cvs.xml.tools');
    Route::post('/cvs-import-xml', [XmlController::class, 'importXml'])->name('cvs.import.xml');
    Route::get('/cvs/{id}/edit', [CVController::class, 'edit'])->whereNumber('id')->name('cvs.edit');
    Route::put('/cvs/{id}', [CVController::class, 'update'])->whereNumber('id')->name('cvs.update');
    Route::delete('/cvs/{id}', [CVController::class, 'destroy'])->whereNumber('id')->name('cvs.destroy');
    Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
    Route::post('/logs/cleanup-old', [LogController::class, 'cleanupOld'])->name('logs.cleanup.old');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
