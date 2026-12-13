<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExtensionAuthCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ExtensionAuthController extends Controller
{
    /**
     * Générer un code temporaire pour l'extension.
     */
    public function generateCode(Request $request)
    {
        $user = $request->user();

        // Supprimer les anciens codes inutilisés.
        $user->extensionAuthCodes()
            ->whereNull('used_at')
            ->delete();

        // Générer un code aléatoire.
        $code = Str::random(64);

        $user->extensionAuthCodes()->create([
            'code_hash' => hash('sha256', $code),
            'expires_at' => now()->addMinutes(2),
        ]);

        return response()->json([
            'success' => true,
            'code' => $code,
            'expires_in' => 120,
        ]);
    }

    /**
     * Échanger le code temporaire contre un token Sanctum.
     */

    public function exchangeCode(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'size:64'],
        ]);

        return DB::transaction(function () use ($validated) {

            $authCode = ExtensionAuthCode::where(
                'code_hash',
                hash('sha256', $validated['code'])
            )
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->lockForUpdate()
            ->first();

            if (!$authCode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Code invalide ou expiré.',
                ], 401);
            }

            // Marquer le code comme utilisé.
            $authCode->update([
                'used_at' => now(),
            ]);

            $user = $authCode->user;

            // Révoquer les anciens tokens de l'extension.
            $user->tokens()
                ->where('name', 'MailShield Extension')
                ->delete();

            // Créer un nouveau token.
            $token = $user->createToken('MailShield Extension')
                ->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Extension connectée avec succès.',
                'user' => $user,
                'token' => $token,
            ]);
        });
    }

}
