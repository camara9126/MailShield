<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{

    public function index(Request $request)
    {
        $user = $request->user();

        // Rechercher le Premium actuellement actif
        $premiumSubscription = $user->subscriptions()
            ->where('plan', 'premium')
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->latest('ends_at')
            ->first();

        // Rechercher une autre formule actuellement active
        $activeSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->latest('id')
            ->first();

        // L'abonnement actif reste prioritaire sur une demande en attente
        $subscription = $premiumSubscription
            ?? $activeSubscription
            ?? $user->subscriptions()->latest('id')->first();

        // Récupérer la demande Premium en cours
        $pendingSubscription = $user->subscriptions()
            ->where('plan', 'premium')
            ->whereIn('status', [
                'pending',
                'payment_pending',
                'verification_pending',
            ])
            ->latest('id')
            ->first();

        $dailyLimit = 3;

        $analysesToday = $user->emailAnalyses()
            ->whereDate('created_at', today())
            ->count();

        $remainingAnalyses = max(
            0,
            $dailyLimit - $analysesToday
        );

        // Calculer les jours restants
        $premiumDaysRemaining = null;

        if ($premiumSubscription && $premiumSubscription->ends_at) {
            $premiumDaysRemaining = now()->startOfDay()
                ->diffInDays(
                    $premiumSubscription->ends_at->startOfDay(),
                    false
                );
        }

        // Afficher le rappel dans les 5 derniers jours
        $showPremiumReminder = $premiumDaysRemaining !== null
            && $premiumDaysRemaining >= 0
            && $premiumDaysRemaining <= 5;

        return view('users.subscription', compact(
            'subscription',
            'pendingSubscription',
            'dailyLimit',
            'analysesToday',
            'remainingAnalyses',
            'premiumDaysRemaining',
            'showPremiumReminder'
        ));
    }


    // Changement de plan Premium
    public function requestPremium(Request $request)
    {
        $user = $request->user();

        // Rechercher une demande Premium existante
        $existingPending = $user->subscriptions()
            ->where('plan', 'premium')
            ->whereIn('status', [
                'pending',
                'payment_pending',
                'verification_pending'
            ])
            ->latest()
            ->first();

        if ($existingPending) {

            // Paiement déjà soumis : attendre la vérification
            if ($existingPending->status === 'verification_pending') {
                return redirect()
                    ->route('subscription')
                    ->with('info', 'Votre paiement est en cours de vérification.');
            }

            // Permettre de choisir ou changer d'opérateur
            return view('users.payment-method');
        }

        // Créer une nouvelle demande Premium
        $user->subscriptions()->create([
            'plan' => 'premium',
            'price' => 2000,
            'status' => 'pending',
            'starts_at' => null,
            'ends_at' => null,
            'payment_url' => null,
            'payment_method' => null,
            'payment_reference' => null,
        ]);

        return view('users.payment-method');
    }




    public function selectPaymentMethod(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => ['required', 'in:orange_money,wave'],
        ]);

        $user = $request->user();

        // Rechercher la demande Premium existante
        $subscription = $user->subscriptions()
            ->where('plan', 'premium')
            ->whereIn('status', ['pending', 'payment_pending'])
            ->latest('id')
            ->first();

        if (!$subscription) {
            return redirect()
                ->route('subscription')
                ->with('error', 'Aucune demande Premium en attente.');
        }

        // Liens provisoires à remplacer par les vrais liens marchands
        $paymentLinks = [
            'orange_money' => 'https://orange-money-lien-provisoire.com',
            'wave' => 'https://pay.wave.com/m/M_sn_O7NHRZUKbmgQ?amount=2000',
        ];

        $paymentUrl = $paymentLinks[$validated['payment_method']];

        $subscription->update([
            'payment_method' => $validated['payment_method'],
            'payment_url' => $paymentUrl,
            'payment_sent_at' => now(),
            'status' => 'payment_pending',
        ]);

        return redirect()->away($paymentUrl);
    }




    public function submitPaymentReference(Request $request)
    {
        $validated = $request->validate([
            'payment_reference' => ['required', 'string', 'min:5', 'max:100'],
        ]);

        $user = $request->user();

        // Retrouver la demande de paiement en attente
        $subscription = $user->subscriptions()
            ->where('plan', 'premium')
            ->where('status', 'payment_pending')
            ->whereNotNull('payment_method')
            ->latest('id')
            ->first();

        if (!$subscription) {
            return redirect()
                ->route('subscription')
                ->with('error', 'Aucune demande de paiement en attente.');
        }

        // Enregistrer la référence et attendre la vérification
        $subscription->update([
            'payment_reference' => trim($validated['payment_reference']),
            'status' => 'verification_pending',
        ]);

        return redirect()
            ->route('subscription')
            ->with(
                'success',
                'Votre référence de paiement a été transmise. Elle sera vérifiée par notre équipe.'
            );
    }



}