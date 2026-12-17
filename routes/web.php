<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\InvitationRegistrationController;
use App\Http\Controllers\Admin\InvitationController;
use App\Http\Controllers\Admin\TesterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Api\AnalysisController;
use App\Http\Controllers\Api\ExtensionAuthController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\DB;
use App\Models\EmailAnalysis;
use App\Models\AnalysisSignal;
use App\Models\Subscription;


Route::get('/', function () {
    return view('sites.welcome');
});

// Route::get('/test', function () {
//     return view('sites.index');
// });

// Guide installation MailShield
Route::get('/guide-installation', function () {
    return view('sites.guide-installation');
})->name('installation.guide');

// Politique de confidentialité
Route::get('/privacy-policy', function () {
    return view('sites.privacy-policy');
})->name('privacy-policy');


// Route Dashboard Utilisateur
Route::get('/dashboard', function () {

    $user = auth()->user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    $userId = Auth::id();

    //  L'abonnement actif reste prioritaire sur une demande en attente
    $subscription=  $activeSubscription = $user->subscriptions()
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
        ->first()?? $user->subscriptions()->latest('id')->first();


    // Vérifier si l'extension MailShield est connectée
    $extensionConnected = $user->tokens()
        ->where('name', 'MailShield Extension')
        ->exists();

    // Vérifier l'abonnement Premium actif
    $premiumSubscription = Subscription::where('user_id', $userId)
        ->where('plan', 'premium')
        ->where('status', 'active')
        ->latest('ends_at')
        ->first();

    // Calculer les jours restants
    $premiumDaysRemaining = null;

    if ($premiumSubscription && $premiumSubscription->ends_at) {
        $premiumDaysRemaining = now()->startOfDay()
            ->diffInDays($premiumSubscription->ends_at->startOfDay(), false);
    }

    // Afficher le rappel dans les 5 derniers jours
    $showPremiumReminder = $premiumDaysRemaining !== null
        && $premiumDaysRemaining >= 0
        && $premiumDaysRemaining <= 5;
        
    // Statistiques générales de l'utilisateur connecté
    $stats = [
        'total' => EmailAnalysis::where('user_id', $userId)->count(),

        'low' => EmailAnalysis::where('user_id', $userId)
            ->where('risk_level', 'low')->count(),

        'medium' => EmailAnalysis::where('user_id', $userId)
            ->where('risk_level', 'medium')->count(),

        'high' => EmailAnalysis::where('user_id', $userId)
            ->where('risk_level', 'high')->count(),

        'critical' => EmailAnalysis::where('user_id', $userId)
            ->where('risk_level', 'critical')->count(),

        'average_score' => round(
            EmailAnalysis::where('user_id', $userId)->avg('risk_score') ?? 0,
            1
        ),
    ];

    // Les 5 dernières analyses
    $recentAnalyses = EmailAnalysis::where('user_id', $userId)
        ->latest()
        ->take(5)
        ->get();

    // Analyses des 7 derniers jours
    $dailyAnalyses = EmailAnalysis::where('user_id', $userId)
        ->where('created_at', '>=', now()->subDays(6)->startOfDay())
        ->select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as total')
        )
        ->groupBy(DB::raw('DATE(created_at)'))
        ->orderBy('date')
        ->get();

    // Nombre total de signaux détectés
    $totalSignals = AnalysisSignal::whereHas('emailAnalysis', function ($query) use ($userId) {
        $query->where('user_id', $userId);
    })->count();

    // Paiement Premium en attente
    $pendingSubscription = $user->subscriptions()
        ->where('plan', 'premium')
        ->whereIn('status', [
            'pending',
            'payment_pending',
            'verification_pending',
        ])
        ->latest('id')
        ->first();

    return view('users.dashboard', compact(
        'user',
        'subscription',
        'extensionConnected',
        'stats',
        'recentAnalyses',
        'dailyAnalyses',
        'totalSignals',
        'premiumSubscription',
        'premiumDaysRemaining',
        'showPremiumReminder',
        'pendingSubscription'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');



// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Liste des testeurs(Utilisateurs)
    Route::get('/testers', [TesterController::class, 'index'])
        ->name('admin.utilisateurs');

    // Abonnés Premium
    Route::get('/abonnes-premium', [PlanController::class, 'premiumSubscribers'])
        ->name('admin.subscriptions.premium');

    // Abonnés Free
    Route::get('/abonnes-free', [PlanController::class, 'freeSubscribers'])
        ->name('admin.subscriptions.free');

    // Paiements en attente
    Route::get('/paiements-en-attente', [PlanController::class, 'pendingPayments'])
        ->name('admin.subscriptions.pending-payments');

    // Paiements à vérifier
    Route::patch('/subscriptions/{subscription}/send-payment-link', [PlanController::class, 'sendPaymentLink'])
        ->name('admin.subscriptions.send-payment-link');

    // Confirmation de paiement
    Route::patch('/subscriptions/{subscription}/confirm-payment', [PlanController::class, 'confirmPayment'])
        ->name('admin.subscriptions.confirm-payment');

    // Liste des demandes Premium à valider
    Route::get('/paiements-premium', [PlanController::class, 'premiumRequests'])
        ->name('admin.subscriptions.premium-requests'); 

    // Historique des paiements
    Route::get('/historique-paiements', [PlanController::class, 'paymentHistory'])
        ->name('admin.payments.history');

    Route::post('/invitations', [InvitationController::class, 'store'])
        ->name('admin.invitations.store');

    Route::patch('/testers/{user}/toggle-status', [TesterController::class, 'toggleStatus'])
        ->name('admin.testers.toggle');


});


// Route Invitation
Route::get('/register/invitation/{token}', [ InvitationRegistrationController::class, 'show'])
    ->name('invitation.register');

Route::post('/register/invitation/{token}', [InvitationRegistrationController::class,'register'])
    ->name('invitation.register.store');


// Route Historiques des Analyses et Details
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/history', function (\Illuminate\Http\Request $request) {

        $query = \App\Models\EmailAnalysis::where('user_id', auth()->id());

        if ($request->filled('risk_level')) {
            $query->where('risk_level', $request->risk_level);
        }

        if ($request->filled('search')) {
            $query->where(
                'sender',
                'like',
                '%' . $request->search . '%'
            );
        }

        $analyses = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('users.history', compact('analyses'));

    })->name('history');

    Route::get('/history/{analysis}', function (\App\Models\EmailAnalysis $analysis) {

        abort_unless(
            $analysis->user_id === auth()->id(),
            404
        );

        $analysis->load('signals');

        return view('users.analysis-detail', compact('analysis'));

    })->name('history.show');

   Route::delete('/history/{analysis}', [AnalysisController::class, 'destroy'])->name('history.destroy');
});


// Route des Subscriptions
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/subscription', [SubscriptionController::class,'index'])
        ->name('subscription');
    Route::post('/subscription/request-premium', [SubscriptionController::class,'requestPremium'])
        ->name('subscription.request-premium');
    Route::post('/subscription/payment-method', [SubscriptionController::class, 'selectPaymentMethod'])
    ->name('subscription.payment-method');
    Route::post('/subscription/payment-reference', [SubscriptionController::class, 'submitPaymentReference'])
    ->name('subscription.payment-reference');
});

// Connexion Application et Extension
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/extension/connect', function () {

        $user = auth()->user();
        // Vérifier si l'extension MailShield est connectée
        $extensionConnected = $user->tokens()
            ->where('name', 'MailShield Extension')
            ->exists();

        return view('extension.connect', compact('extensionConnected'));
    })->name('extension.connect');

    Route::post('/extension/generate-code', [ExtensionAuthController::class, 'generateCode'])
        ->middleware('throttle:3,1')
        ->name('extension.generate-code');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
