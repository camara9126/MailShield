<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscription;

class PlanController extends Controller
{
    public function sendPaymentLink(Request $request, Subscription $subscription)
    {
        $request->validate([
            'payment_url' => ['required', 'url', 'max:2000'],
        ]);

        if ($subscription->plan !== 'premium' || $subscription->status !== 'pending') {
            return back()->with('error', 'Cette demande ne peut pas recevoir de lien de paiement.');
        }

        $subscription->update([
            'payment_url' => $request->payment_url,
            'payment_sent_at' => now(),
            'status' => 'payment_pending',
        ]);

        return back()->with('success', 'Le lien de paiement a été envoyé avec succès.');
    }


    public function confirmPayment(Subscription $subscription)
    {
        if (
            $subscription->plan !== 'premium' ||
            $subscription->status !== 'payment_pending' ||
            empty($subscription->payment_url)
        ) {
            return back()->with('error', 'Cette demande ne peut pas être confirmée.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($subscription) {

            // Désactiver les anciens abonnements actifs
            Subscription::where('user_id', $subscription->user_id)
                ->where('status', 'active')
                ->update([
                    'status' => 'cancelled',
                ]);

            // Activer le Premium
            $subscription->update([
                'price' => 2000,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addDays(30),
                'payment_confirmed_at' => now(),
            ]);

            // Supprimer l'ancien Plan(Free)
            // $oldsubscription = Subscription::where('user_id', $subscription->user_id)
            //     ->where('status', 'cancelled')
            //     ->delete();
                
        });

        return back()->with('success', 'Paiement confirmé. L’abonnement Premium est maintenant actif.');
    }

}
