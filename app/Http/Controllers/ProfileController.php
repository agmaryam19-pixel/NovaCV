<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    // Afficher le formulaire de modification du profil
   // On envoie les données de l'utilisateur connecté à la vue
    public function edit(Request $request): View
    {
       // عرض formulaire ديال تعديل profile
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Mettre à jour les champs utilisateur avec les données validées
        $request->user()->fill($request->validated());

        // Si l'email est modifié, on annule la vérification de l'email
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        // Sauvegarder les modifications dans la base de données
        $request->user()->save();

        // Rediriger vers la page profil avec un message de succès
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Vérifier le mot de passe actuel avant suppression du compte
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current-password'],
        ]);

        $user = $request->user();

        // Déconnecter l'utilisateur
        Auth::logout();

        // Supprimer le compte utilisateur de la base de données
        $user->delete();

        // Supprimer la session et régénérer le token de sécurité
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Rediriger vers la page d'accueil après suppression du compte
        return Redirect::to('/');
    }
}
