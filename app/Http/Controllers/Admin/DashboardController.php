<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $users = \App\Models\User::where('role', 'client')->latest()->get();

        $invitations = \App\Models\Invitation::with('creator')->latest()->get();

        $dailyAnalyses = \App\Models\EmailAnalysis::selectRaw('DATE(created_at) as date, COUNT(*) as total')
        ->where('created_at', '>=', now()->subDays(6)->startOfDay())
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        $analysisStats = \App\Models\EmailAnalysis::selectRaw('risk_level, COUNT(*) as total')
            ->groupBy('risk_level')
            ->pluck('total', 'risk_level');

        $averageScore = \App\Models\EmailAnalysis::avg('risk_score') ?? 0;

        $stats = [
            'total_users' => \App\Models\User::where('role', 'client')
                ->count(),

            'active_users' => \App\Models\User::where('role', 'client')
                ->where('is_active', true)
                ->count(),

            'pending_invitations' => \App\Models\Invitation::whereNull('used_at')
                ->where('expires_at', '>', now())
                ->count(),

            'total_analyses' => \App\Models\EmailAnalysis::count(),
        ];

        $recentAnalyses = \App\Models\EmailAnalysis::with('user')->latest()->take(5)->get();

        $premiumRequests = \App\Models\Subscription::with('user')->where('plan', 'free')
            ->whereHas('user', function ($query) {
                    $query->where('is_active', true);
                })
            ->whereIn('status', ['pending', 'payment_pending'])
            ->latest()
            ->get();

       
        $commercialStats = [
            'active_free' => \App\Models\Subscription::where('plan', 'free')
                ->whereHas('user', function ($query) {
                    $query->where('is_active', true);
                })
                ->where('status', 'active')
                ->count(),

            'active_premium' => \App\Models\Subscription::where('plan', 'premium')
                ->whereHas('user', function ($query) {
                    $query->where('is_active', true);
                })
                ->where('status', 'active')
                ->count(),

            // Demandes en attente de choix ou de paiement
            'pending_payments' => \App\Models\Subscription::where('plan', 'premium')
                ->whereHas('user', function ($query) {
                    $query->where('is_active', true);
                })
                ->whereIn('status', ['pending', 'payment_pending'])
                ->count(),

            // Paiements soumis et à vérifier
            'verification_pending' => \App\Models\Subscription::where('plan', 'premium')
                ->whereHas('user', function ($query) {
                    $query->where('is_active', true);
                })
                ->where('status', 'verification_pending')
                ->count(),

            // revenue totale
            'total_revenue' => \App\Models\Subscription::where('plan', 'premium')
                ->where('status', 'active')
                ->whereNotNull('payment_confirmed_at')
                ->sum('price'),
        ];


        return view('admin.dashboard', compact(
            'stats',
            'users',
            'invitations',
            'analysisStats',
            'dailyAnalyses',
            'averageScore',
            'recentAnalyses',
            'premiumRequests',
            'commercialStats'
        ));
    }

    
}
