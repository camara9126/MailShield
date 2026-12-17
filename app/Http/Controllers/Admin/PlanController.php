<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\Payment;

class PlanController extends Controller
{
    // Envoyer un lien de paiement pour une demande Premium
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


    // Liste des abonnés Premium actifs
    public function premiumSubscribers(Request $request)
    {
        $query =Subscription::with('user')
            ->where('plan', 'premium')
            ->where('status', 'active')
            ->whereHas('user', function ($query) {
                $query->where('is_active', true);
            })
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->latest('id');

        // Recherche par nom, email ou référence
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('merchant_reference', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }
        $subscribers = $query->paginate(15)->withQueryString();

        return view('admin.premium-subscribers', compact('subscribers'));
    }


    // Liste des abonnés Free actifs
    public function freeSubscribers(Request $request)
    {
        $query =Subscription::with('user')
            ->where('plan', 'free')
            ->where('status', 'active')
            ->whereHas('user', function ($query) {
                $query->where('is_active', true);
            })
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->latest('id');

        // Recherche par nom, email ou référence
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('merchant_reference', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }
        $subscribers = $query->paginate(15)->withQueryString();

        return view('admin.free-subscribers', compact('subscribers'));
    }


    // Liste des paiements en attente
    public function pendingPayments()
    {
        $payments = Subscription::with('user')
            ->where('plan', 'premium')
            ->whereIn('status', ['pending', 'payment_pending'])
            ->whereHas('user', function ($query) {
                $query->where('is_active', true);
            })
            ->latest('id')
            ->get();

        return view('admin.pending-payments', compact('payments'));
    }

    // Liste des demandes Premium à valider (paiements soumis et à vérifier)
    public function premiumRequests()
    {

        $payments = Subscription::with('user')
            ->where('plan', 'premium')
            ->where('status', 'verification_pending')
            ->whereHas('user', function ($query) {
                $query->where('is_active', true);
            })
            ->latest('id')
            ->get();

        return view('admin.premium-requests', compact('payments'));
    }
   
    // Confirmer un paiement pour une demande Premium
    public function confirmPayment(Subscription $subscription)
    {
        if (
            $subscription->plan !== 'premium' ||
            $subscription->status !== 'verification_pending' ||
            empty($subscription->payment_reference) ||
            empty($subscription->payment_method)
        ) {
            return back()->with(
                'error',
                'Cette demande ne peut pas être confirmée. Vérifiez la référence et le statut du paiement.'
            );
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($subscription) {

            // Verrouiller la demande pour éviter une double confirmation simultanée
            $subscription = Subscription::whereKey($subscription->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Vérifier à nouveau le statut après verrouillage
            if ($subscription->status !== 'verification_pending') {
                throw new \RuntimeException('Ce paiement a déjà été traité.');
            }

            // Enregistrer le paiement confirmé
            Payment::create([
                'user_id' => $subscription->user_id,
                'subscription_id' => $subscription->id,
                'amount' => 2000,
                'payment_method' => $subscription->payment_method,
                'payment_reference' => $subscription->payment_reference,
                'status' => 'confirmed',
                'confirmed_at' => now(),
            ]);

            // Désactiver les anciens abonnements actifs
            Subscription::where('user_id', $subscription->user_id)
                ->where('status', 'active')
                ->whereHas('user', function ($query) {
                    $query->where('is_active', true);
                })
                ->update([
                    'status' => 'cancelled',
                ]);

            // Activer le Premium pendant 30 jours
            $subscription->update([
                'price' => 2000,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addDays(30),
                'payment_confirmed_at' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Paiement confirmé. L’abonnement Premium est maintenant actif.'
        );
    }


    public function paymentHistory(Request $request)
    {
        $query = \App\Models\Payment::with(['user', 'subscription'])
            ->latest('confirmed_at');

        // Recherche par nom, email ou référence
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('payment_reference', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filtre par mois
        if ($request->filled('month')) {
            $query->whereMonth('confirmed_at', $request->month);
        }

        // Filtre par année
        if ($request->filled('year')) {
            $query->whereYear('confirmed_at', $request->year);
        }

        $payments = $query->paginate(15)->withQueryString();

        // Total des paiements confirmés selon les filtres
        $totalRevenue = (clone $query)->where('status', 'confirmed')->sum('amount');

        // Années disponibles
        $years = \App\Models\Payment::whereNotNull('confirmed_at')
            ->selectRaw('YEAR(confirmed_at) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('admin.payments.history', compact(
            'payments',
            'totalRevenue',
            'years'
        ));
    }


}
