<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class InvitationRegistrationController extends Controller
{
    public function show(string $token)
    {
        $invitation = Invitation::where(
            'token_hash',
            hash('sha256', $token)
        )->first();

        if (!$invitation || !$invitation->isValid()) {
            abort(403, 'Cette invitation est invalide ou expirée.');
        }

        return view('auth.invitation-register', [
            'invitation' => $invitation,
            'token' => $token,
        ]);
    }

    public function register(Request $request, string $token)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($validated, $token) {

            $invitation = Invitation::where(
                'token_hash',
                hash('sha256', $token)
            )->lockForUpdate()->first();

            if (!$invitation || !$invitation->isValid()) {
                throw ValidationException::withMessages([
                    'invitation' => 'Cette invitation est invalide, expirée ou déjà utilisée.',
                ]);
            }

            if (\App\Models\User::where('email', $invitation->email)->exists()) {
                throw ValidationException::withMessages([
                    'email' => 'Un compte existe déjà avec cette adresse e-mail.',
                ]);
            }

            $user = \App\Models\User::create([
                'name' => $validated['name'],
                'email' => $invitation->email,
                'password' => $validated['password'],
                'role' => 'tester',
                'is_active' => true,
            ]);

            $invitation->update([
                'used_at' => now(),
            ]);

            return $user;
        });

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('login')->with(
            'status',
            'Votre compte MailShield a été créé avec succès. Vous pouvez vous connecter.'
        );
    }
}
