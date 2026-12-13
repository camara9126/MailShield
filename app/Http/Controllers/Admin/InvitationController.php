<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        // Génération d'un jeton aléatoire sécurisé
        $token = Str::random(64);

        // Création de l'invitation
        $invitation = Invitation::create([
            'created_by' => $request->user()->id,
            'email' => strtolower($validated['email']),
            'token_hash' => hash('sha256', $token),
            'expires_at' => now()->addDays(7),
        ]);

        // Lien à transmettre au futur testeur
        $link = url('/register/invitation/' . $token);

        return redirect()
        ->route('admin.dashboard')
        ->with('success', 'Invitation créée avec succès.')
        ->with('invitation_link', $link)
        ->with('invitation_email', $invitation->email);
    }
}
