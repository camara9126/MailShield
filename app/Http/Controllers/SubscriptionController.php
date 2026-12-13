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

        $subscription = $user->subscriptions()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        $dailyLimit = 3;

        $analysesToday = $user->emailAnalyses()
            ->whereDate('created_at', today())
            ->count();

        $remainingAnalyses = max(
            0,
            $dailyLimit - $analysesToday
        );

        return view('users.subscription', compact(
            'subscription',
            'dailyLimit',
            'analysesToday',
            'remainingAnalyses'
        ));
    }

    // Changement de plan Premium
    public function requestPremium(Request $request)
    {
        $user = $request->user();

        $existingPending = $user->subscriptions()
            ->where('plan', 'premium')
            ->whereIn('status', 'pending', 'payment_pending')
            ->exists();

        if ($existingPending) {
            return redirect()
                ->route('subscription')
                ->with('info', 'Votre demande Premium est déjà en attente.');
        }

        $activePremium = $user->subscriptions()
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
            ->exists();

        if ($activePremium) {
            return redirect()
                ->route('subscription')
                ->with('info', 'Vous possédez déjà un abonnement Premium actif.');
        }

        DB::transaction(function () use ($user) {
            $user->subscriptions()->create([
                'plan' => 'premium',
                'status' => 'pending',
                'starts_at' => null,
                'ends_at' => null,
            ]);
        });

        return redirect()
            ->route('subscription')
            ->with('success', 'Votre demande Premium a été envoyée. Elle sera traitée par l’administration après vérification.');
    }
}