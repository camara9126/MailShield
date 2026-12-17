<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class TesterController extends Controller
{
    // liste des testeurs(Utilisateurs)
    public function index(Request $request)
    {
        $query = User::where('role', 'client')
            ->where('is_active', true)
            ->latest();


        // Recherche par nom, email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");  
            });
        }
        $testers = $query->paginate(15)->withQueryString();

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
