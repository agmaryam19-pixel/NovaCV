<?php

namespace App\Http\Controllers\Trigger;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LogController extends Controller
{
    // Afficher les logs (admin seulement)
    public function index(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
                                      //هادشي translation
                                      //يعني كيقلب على:
                                      //admin_only
// فملف:
// lang/fr/messages.php
            return redirect('/cvs')->with('error', __('messages.admin_only'));
        }

        $request->validate([
            'date_debut' => ['nullable', 'date'],
                                     //خاصها تكون بعد أو نفس date_debut
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
        ]);

        $query = DB::table('logs');

        if ($request->filled('date_debut')) {
            //جيب logs لي deleted_at ديالهم أكبر أو يساوي date_debut.
            $query->whereDate('deleted_at', '>=', $request->date_debut);
        }
        //ذا date_fin معمرة
        if ($request->filled('date_fin')) {
            //يب logs لي التاريخ ديالهم أقل أو يساوي date_fin.
            $query->whereDate('deleted_at', '<=', $request->date_fin);
        }

        $logs = $query->orderByDesc('id')->get();

        return view('logs.index', compact('logs'));
    }

    // Supprimer les anciens logs (plus de 30 jours)
    public function cleanupOld()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/cvs')->with('error', __('messages.admin_only'));
        }

        $deletedCount = DB::table('logs') //هاد المتغير فيه عدد logs لي تم حذفهم.
        //يب logs لي فات عليهم أكثر من 30 يوم.
            ->where('deleted_at', '<', now()->subDays(30))
            ->delete();

        return redirect()
            ->route('logs.index')
            ->with('success', $deletedCount . ' ancien(s) log(s) supprime(s).');
            // exemple:5 anciens logs supprimés
    }
}
