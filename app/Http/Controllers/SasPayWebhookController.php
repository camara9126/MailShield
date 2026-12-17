<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Subscription;
use App\Models\Payment;

class SasPayWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // 1. Vérifier le secret
        $secret = config('services.saspay.webhook_secret');

        if (empty($secret)) {
            Log::error('SasPay : secret webhook non configuré.');
            return response()->json(['success' => false], 500);
        }

        // 2. Vérifier les en-têtes
        $signature = $request->header('X-Webhook-Signature');
        $timestamp = $request->header('X-Webhook-Timestamp');

        if (!$signature || !$timestamp || !is_numeric($timestamp)) {
            return response()->json(['success' => false], 401);
        }

        if (abs(time() - (int) $timestamp) > 300) {
            return response()->json(['success' => false], 401);
        }

        // 3. Vérifier la signature HMAC
        $body = $request->getContent();

        $expectedSignature = hash_hmac(
            'sha256',
            $timestamp . '.' . $body,
            $secret
        );

        $receivedSignature = preg_replace('/^sha256=/', '', $signature);

        if (!hash_equals($expectedSignature, $receivedSignature)) {
            Log::warning('SasPay : signature invalide.');
            return response()->json(['success' => false], 401);
        }

        // 4. Lire la notification
        $payload = json_decode($body, true);

        if (!is_array($payload)) {
            return response()->json(['success' => false], 400);
        }

        $event = $payload['event'] ?? $request->header('X-Webhook-Event');
        $data = $payload['data'] ?? [];

        // Ignorer les événements autres que les paiements réussis
        if ($event !== 'transaction.success') {
            return response()->json([
                'success' => true,
                'message' => 'Événement reçu.',
            ]);
        }

        // 5. Récupérer les informations du paiement
        $merchantReference = $data['metadata']['reference_mailshield'] ?? null;
        $transactionReference = $data['id'] ?? null;
        $status = $data['status'] ?? null;
        $amount = $data['amount'] ?? null;
        $currency = $data['currency'] ?? null;
        $type = $data['type'] ?? null;

        Log::info('SasPay : paiement réussi reçu.', [
            'transaction_id' => $transactionReference,
            'status' => $status,
            'metadata_present' => !empty($merchantReference),
        ]);

        // 6. Vérifier toutes les informations obligatoires
        if (
            empty($merchantReference) ||
            empty($transactionReference) ||
            $status !== 'SUCCESS' ||
            !is_numeric($amount) ||
            (float) $amount !== 2000.0 ||
            $currency !== 'XOF' ||
            $type !== 'PAIEMENT'
        ) {
            Log::warning('SasPay : paiement ignoré, données invalides.', [
                'transaction_id' => $transactionReference,
                'status' => $status,
                'amount' => $amount,
                'currency' => $currency,
                'type' => $type,
                'metadata_present' => !empty($merchantReference),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Paiement non traité.',
            ]);
        }

        // 7. Enregistrer et activer Premium
        try {
            DB::transaction(function () use (
                $merchantReference,
                $transactionReference
            ) {
                $subscription = Subscription::where(
                    'merchant_reference',
                    $merchantReference
                )->lockForUpdate()->first();

                if (!$subscription || $subscription->plan !== 'premium') {
                    Log::warning('SasPay : souscription introuvable.', [
                        'merchant_reference' => $merchantReference,
                    ]);

                    return;
                }

                // Empêcher le double traitement
                $existingPayment = Payment::where(
                    'payment_method',
                    'saspay'
                )->where(
                    'payment_reference',
                    $transactionReference
                )->exists();

                if ($existingPayment) {
                    return;
                }

                // Vérifier que la demande est encore en attente
                if (!in_array($subscription->status, [
                    'pending',
                    'payment_pending',
                    'verification_pending',
                ])) {
                    return;
                }

                // Enregistrer le paiement
                Payment::create([
                    'user_id' => $subscription->user_id,
                    'subscription_id' => $subscription->id,
                    'amount' => 2000,
                    'payment_method' => 'saspay',
                    'payment_reference' => $transactionReference,
                    'status' => 'confirmed',
                    'confirmed_at' => now(),
                ]);

                // Désactiver les anciennes souscriptions actives
                Subscription::where('user_id', $subscription->user_id)
                    ->where('id', '!=', $subscription->id)
                    ->where('status', 'active')
                    ->update(['status' => 'cancelled']);

                // Activer Premium pendant 30 jours
                $subscription->update([
                    'status' => 'active',
                    'starts_at' => now(),
                    'ends_at' => now()->addDays(30),
                    'payment_confirmed_at' => now(),
                    'payment_method' => 'saspay',
                    'payment_reference' => $transactionReference,
                ]);
            });

        } catch (\Throwable $e) {
            Log::error('SasPay : erreur traitement paiement.', [
                'error' => $e->getMessage(),
                'transaction_id' => $transactionReference,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur de traitement.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification traitée.',
        ]);
    }
}