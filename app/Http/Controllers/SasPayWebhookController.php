<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SasPayWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // Récupérer le secret webhook
        $secret = config('services.saspay.webhook_secret');

        if (empty($secret)) {
            Log::error('SasPay webhook : secret non configuré.');

            return response()->json([
                'success' => false,
                'message' => 'Webhook non configuré.',
            ], 500);
        }

        // Récupérer les informations de signature
        $signature = $request->header('X-Webhook-Signature');
        $timestamp = $request->header('X-Webhook-Timestamp');

        if (!$signature || !$timestamp || !is_numeric($timestamp)) {
            return response()->json([
                'success' => false,
                'message' => 'Signature ou timestamp manquant.',
            ], 401);
        }

        // Vérifier que la notification n'est pas trop ancienne
        if (abs(time() - (int) $timestamp) > 300) {
            return response()->json([
                'success' => false,
                'message' => 'Timestamp expiré.',
            ], 401);
        }

        // Vérifier la signature HMAC SHA-256
        $body = $request->getContent();
        $signedPayload = $timestamp . '.' . $body;

        $expectedSignature = hash_hmac(
            'sha256',
            $signedPayload,
            $secret
        );

        $receivedSignature = preg_replace(
            '/^sha256=/',
            '',
            $signature
        );

        if (!hash_equals($expectedSignature, $receivedSignature)) {
            Log::warning('SasPay webhook : signature invalide.');

            return response()->json([
                'success' => false,
                'message' => 'Signature invalide.',
            ], 401);
        }

        // Lire les données reçues
        $payload = json_decode($body, true);

        if (!is_array($payload)) {
            return response()->json([
                'success' => false,
                'message' => 'Payload JSON invalide.',
            ], 400);
        }

        $event = $payload['event'] ?? $request->header('X-Webhook-Event');
        $data = $payload['data'] ?? [];

        // Journaliser les informations utiles sans données personnelles
        Log::info('Notification SasPay reçue.', [
            'event' => $event,
            'transaction_id' => $data['id'] ?? null,
            'reference' => $data['reference'] ?? null,
            'status' => $data['status'] ?? null,
            'metadata' => $data['metadata'] ?? null,
            'payload_keys' => array_keys($data),
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Notification reçue.',
        ], 200);
    }
}
