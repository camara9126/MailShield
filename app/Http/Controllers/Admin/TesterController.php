<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class TesterController extends Controller
{
    // liste des testeurs(Utilisateurs)
    public function index()
    {
        $testers = User::where('role', 'client')->latest()->get();

        return view('admin.utilisateurs', compact('testers'));
    }

    // Activer / Désactiver un testeur(Utilisateur)
    public function toggleStatus(User $user)
    {
        if ($user->role !== 'client') {
            abort(404);
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return redirect()
            ->back()
            ->with('success', 'Le statut du testeur a été modifié.');
    }
}
