<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MailShield — Dashboard</title>

    <link rel="icon" href="{{ asset('logo/logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, -apple-system, BlinkMacSystemFont,
            "Segoe UI", Arial, sans-serif;
            background: #f4f7fb;
            color: #172033;
        }

        .dashboard {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px;
        }

        /* HEADER */
        .header-actions {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 2;
            gap: 20px;
            flex-wrap: wrap;
            background: #172554;
            color: white;
            /* border-radius: 20px; */
            /* margin-bottom: 30px; */
            padding: 28px;
            /* overflow: hidden; */
            box-shadow: 0 10px 30px rgba(15, 23, 42, .15);
        }

        .header-actions h1 {
            position: relative;
            z-index: 1;
            margin: 0 0 8px;
            font-size: 30px;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .header-actions p {
            position: relative;
            z-index: 1;
            margin: 0;
            color: #cbd5e1;
            font-size: 14px;
        }

        

        .header-link,
        #logoutButton {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 14px;
            border: 1px solid #64748b;
            border-radius: 8px;
            background: transparent;
            color: white;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        #logoutButton {
            border-color: #dc2626;
            background: white;
            color: #dc2626;
        }

        #logoutButton:hover {
            background: #dc2626;
            color: white;
        }

        .header::after {
            content: "";
            position: absolute;
            right: -40px;
            top: -60px;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .06);
        }

        h2 {
            margin: 0 0 20px;
            font-size: 20px;
            font-weight: 700;
            color: #172033;
        }

        .user-menu {
            position: relative;
        }

        .user-menu-button {
            display: flex;
            align-items: center;
            gap: 9px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 9px 13px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .user-menu-button:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .user-avatar {
            width: 27px;
            height: 27px;
            background: #60a5fa;
            color: #172554;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 190px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border: 1px solid #e8edf5;
            overflow: hidden;
            z-index: 1000;
        }

        .dropdown-menu.active {
            display: block;
        }

        .dropdown-menu a,
        .dropdown-menu button {
            display: block;
            width: 100%;
            padding: 12px 15px;
            text-align: left;
            background: white;
            border: none;
            color: #334155;
            font-size: 13px;
            cursor: pointer;
        }

        .dropdown-menu a:hover,
        .dropdown-menu button:hover {
            background: #f1f5f9;
        }

        .dropdown-menu .logout-button {
            color: #dc2626;
            border-top: 1px solid #edf1f5;
        }

        .plan-name {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #dcfce7;
            color: #15803d;
        }

        .status.inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .status.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .usage-number {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .progress {
            height: 9px;
            background: #e5e7eb;
            border-radius: 20px;
            overflow: hidden;
            margin: 15px 0;
        }

        .progress-bar {
            height: 100%;
            background: #2563eb;
            border-radius: 20px;
        }

        .muted {
            color: #718096;
            font-size: 14px;
            line-height: 1.6;
        }
        
        /* STATISTIQUES */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 125px;
            padding: 22px;
            background: #fff;
            border: 1px solid #e7ebf2;
            border-radius: 16px;
            box-shadow: 0 5px 18px rgba(15, 23, 42, .05);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(15, 23, 42, .09);
        }

        .card-title {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .2px;
        }

        .card strong {
            margin-top: 15px;
            font-size: 34px;
            line-height: 1;
            color: #111827;
        }

        .card.low { border-left: 4px solid #22c55e; }
        .card.medium { border-left: 4px solid #f59e0b; }
        .card.high { border-left: 4px solid #ef4444; }
        .card.critical { border-left: 4px solid #991b1b; }

        /* GRAPHIQUES */
        .risk-charts-container {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            width: 100%;
            margin-top: 24px;
        }

        .risk-chart-card {
            min-width: 0;
            padding: 24px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
        }

        .risk-chart-card h3 {
            margin: 0 0 20px;
            color: #1f2937;
            font-size: 16px;
            font-weight: 700;
        }

        .risk-chart-row {
            margin-bottom: 18px;
        }

        .risk-chart-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 7px;
            color: #374151;
            font-size: 14px;
        }

        .risk-chart-track,
        .daily-chart-track {
            width: 100%;
            height: 12px;
            overflow: hidden;
            background: #f3f4f6;
            border-radius: 999px;
        }

        .risk-chart-bar,
        .daily-chart-bar {
            height: 100%;
            border-radius: 999px;
            transition: width .3s ease;
        }

        .risk-chart-bar.low { background: #16a34a; }
        .risk-chart-bar.medium { background: #f59e0b; }
        .risk-chart-bar.high { background: #dc2626; }
        .risk-chart-bar.critical { background: #7f1d1d; }

        .risk-chart-empty,
        .daily-chart-empty {
            color: #6b7280;
            font-size: 14px;
        }

        .daily-chart-row {
            display: grid;
            grid-template-columns: 90px minmax(0, 1fr) 30px;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .daily-chart-date {
            color: #374151;
            font-size: 12px;
        }

        .daily-chart-track {
            height: 14px;
        }

        .daily-chart-bar {
            min-width: 0;
            background: #2563eb;
        }

        .daily-chart-count {
            text-align: right;
            color: #1f2937;
            font-size: 13px;
            font-weight: 600;
        }

        /* SIGNAUX */
        .signals {
            margin-top: 28px;
        }

        .signal-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 20px 24px;
            background: white;
            border: 1px solid #e7ebf2;
            border-radius: 16px;
            box-shadow: 0 5px 18px rgba(15, 23, 42, .05);
        }

        .signal-card span {
            color: #475569;
            font-size: 14px;
            font-weight: 600;
        }

        .signal-card strong {
            font-size: 30px;
            color: #ef4444;
        }

        /* HISTORIQUE */
        .history-filter {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
            margin-bottom: 15px;
        }

        .history-filter label {
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
        }

        #riskFilter {
            min-width: 175px;
            padding: 10px 14px;
            border: 1px solid #dbe2ea;
            border-radius: 10px;
            background: white;
            color: #1e293b;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .history {
            margin-top: 10px;
        }

        .history-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 17px 20px;
            background: white;
            border: 1px solid #e7ebf2;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .04);
            cursor: pointer;
            text-decoration: none;
            overflow: hidden;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .history-item:hover {
            transform: translateY(-2px);
            border-color: #cbd5e1;
            box-shadow: 0 10px 22px rgba(15, 23, 42, .08);
        }

        .history-info {
            flex: 1;
            min-width: 0;
        }

        .history-sender {
            margin-bottom: 5px;
            overflow: hidden;
            color: #172033;
            font-weight: 700;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .history-subject {
            margin-top: 3px;
            overflow: hidden;
            color: #64748b;
            font-size: 13px;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .history-date {
            margin-top: 5px;
            color: #94a3b8;
            font-size: 12px;
        }

        .history-score {
            min-width: 70px;
            color: #334155;
            font-size: 17px;
            font-weight: 700;
            text-align: center;
        }

        .history-level {
            min-width: 90px;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
        }

        .level-low { color: #15803d; background: #dcfce7; }
        .level-medium { color: #b45309; background: #fef3c7; }
        .level-high { color: #b91c1c; background: #fee2e2; }
        .level-critical { color: #7f1d1d; background: #fecaca; }

        .empty-history {
            padding: 30px;
            background: white;
            border: 1px solid #e7ebf2;
            border-radius: 14px;
            color: #64748b;
            text-align: center;
        }

        .history-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .history-footer a {
            color: #2563eb;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        /* DÉTAIL */
        .analysis-detail {
            display: none;
            margin-top: 30px;
            padding: 28px;
            background: white;
            border: 1px solid #e7ebf2;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .08);
        }

        .analysis-detail.visible {
            display: block;
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 18px;
            border-bottom: 1px solid #edf0f4;
        }

        .detail-header h2 {
            margin: 0;
        }

        #closeDetail {
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 9px;
            background: #f1f5f9;
            color: #475569;
            font-size: 16px;
            cursor: pointer;
        }

        .detail-score {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .detail-score strong {
            font-size: 34px;
            color: #111827;
        }

        .detail-recommendation {
            margin-bottom: 20px;
            padding: 18px 20px;
            background: #f8fafc;
            border-left: 4px solid #64748b;
            border-radius: 12px;
        }

        .detail-recommendation p {
            margin: 7px 0 0;
            color: #64748b;
            line-height: 1.6;
        }

        .status {
            margin-top: 22px;
            color: #94a3b8;
            font-size: 13px;
            text-align: center;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .risk-charts-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .dashboard {
                padding: 18px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
                padding: 24px;
                border-radius: 16px;
            }

            .header h1 {
                font-size: 25px;
            }

            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .history-filter {
                justify-content: space-between;
            }

            #riskFilter {
                min-width: 0;
                max-width: 65%;
            }

            .history-item {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }

            .history-score,
            .history-level {
                text-align: left;
            }

            .history-level {
                min-width: auto;
            }

            .analysis-detail {
                padding: 20px;
            }

            .risk-chart-card {
                padding: 18px;
            }
        }

        @media (max-width: 420px) {
            .dashboard {
                padding: 12px;
            }

            .header {
                padding: 20px;
            }

            .header-actions {
                width: 100%;
            }

            .header-link,
            #logoutButton {
                flex: 1;
            }

            .daily-chart-row {
                grid-template-columns: 72px minmax(0, 1fr) 24px;
                gap: 7px;
            }

            .daily-chart-date {
                font-size: 11px;
            }

            .card {
                padding: 18px;
            }

            .card strong {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>
    <nav class="header-actions">

        <div>
            <div>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-lg font-bold">
                    <span class="text-xl font-bold "><img src="{{ asset('logo/logo.png') }}" width="40" alt=""></span>
                    MailShield
                </a>
            </div>
        </div>

        <div class="user-menu">

            <button type="button" class="user-menu-button" id="userMenuButton">

                <span class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>

                <span>⌄</span>

            </button>

            <div class="dropdown-menu" id="userDropdown">

                <a href="{{ route('profile.edit') }}">
                    Mon profil
                </a>
                
                <a href="{{ route('history') }}">
                    Historique
                </a>

                <a href="{{ route('subscription') }}">
                    Mon abonnement
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="logout-button">
                        Déconnexion
                    </button>
                </form>

            </div>

        </div>

    </nav>

    <div class="dashboard">

        <main>
            <section class="overview">

                @if (!$extensionConnected)
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 mb-6">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <div>
                                <h3 class="text-lg font-bold text-blue-900">
                                    🛡️ Connectez votre extension MailShield
                                </h3>

                                <p class="text-sm text-blue-800 mt-2">
                                    Pour profiter pleinement de MailShield et analyser automatiquement
                                    vos emails suspects sur Gmail, connectez d'abord votre extension Chrome.
                                </p>
                            </div>

                            <a href="{{ route('extension.connect') }}"
                            class="inline-block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold px-3 py-2 rounded-lg transition">
                                Connecter mon extension
                            </a>

                        </div>

                    </div>
                @endif   

                @if ($showPremiumReminder)
                    <div class="bg-amber-50 border border-amber-300 rounded-xl p-5 mb-6">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <div>
                                <h3 class="text-lg font-bold text-amber-900">
                                    ⏳ Votre abonnement Premium expire bientôt
                                </h3>

                                <p class="text-sm text-amber-800 mt-2">
                                    @if ($premiumDaysRemaining === 0)
                                        Votre abonnement Premium expire aujourd'hui.
                                    @elseif ($premiumDaysRemaining === 1)
                                        Votre abonnement Premium expire demain.
                                    @else
                                        Votre abonnement Premium expire dans
                                        {{ $premiumDaysRemaining }} jours.
                                    @endif
                                </p>

                                <p class="text-xs text-amber-700 mt-2">
                                    Date de fin :
                                    {{ $premiumSubscription->ends_at->format('d/m/Y') }}
                                </p>
                            </div>

                            <a href="{{ route('subscription') }}"
                            class="inline-block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-lg transition">
                                Renouveler mon abonnement
                            </a>

                        </div>

                    </div>
                @endif

                <!-- Demande de paiement en attente -->
                @if($pendingSubscription && $pendingSubscription->status === 'payment_pending')

                    <section class="card" style="margin-bottom: 25px;">

                        <h3>💳 Finaliser votre paiement Premium</h3>

                        <p class="muted" style="margin-bottom: 15px;">
                            Vous avez déjà une demande Premium en attente de paiement. Veuillez compléter le paiement <br>
                            pour activer votre abonnement(<code>2.000 FCFA</code>).
                        </p>

                        <form action="{{ route('subscription.payment-method') }}" method="POST">

                            @csrf

                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-3 py-2 rounded-lg transition">
                                Finaliser mon paiement
                            </button>

                        </form>

                    </section>
                @endif


                <h2>📊 Vue d'ensemble</h2>

                <div class="risk-charts-container" style="margin-bottom: 30px;">

                    @php
                        $plan = strtolower($subscription->plan ?? 'free');
                        $price = $subscription->price;
                        $isPremium = $plan === 'premium';

                        $isActive = $subscription
                        && $subscription->status === 'active'
                        && (!$subscription->starts_at || $subscription->starts_at->lte(now()))
                        && (!$subscription->ends_at || $subscription->ends_at->gte(now()));
                        
                        $paymentPending = $subscription && $subscription->status === 'payment_pending';

                        $pending= $subscription && $subscription->status === 'pending';

                        $statusLabel = $isActive
                                ? 'Actif'
                            :($paymentPending
                                ? 'Paiement en attente'
                            : ($pending
                                ? 'En attente'
                            : 'Inactif'));

                            $dailyLimit = 3;

                        $analysesToday = $user->emailAnalyses()
                            ->whereDate('created_at', today())
                            ->count();

                        $remainingAnalyses = max(
                            0,
                            $dailyLimit - $analysesToday
                        );

                        $usagePercent = $dailyLimit > 0
                            ? min(100, ($analysesToday / $dailyLimit) * 100)
                            : 0;

                    @endphp
                    {{-- Votre offre actuelle --}}
                    <div class="risk-chart-card">
                        <h3>Votre offre actuelle</h3>

                        <div class="plan-name">
                            {{ ucfirst($plan) }} <br>
                            <span class="status {{ $isActive ? '' : (($statusLabel === 'En attente') ? 'pending' :  'inactive') }}">
                                {{ $statusLabel }}
                            </span>                            
                        </div>

                        <p class="muted" style="margin-top:18px;">
                            @if($isPremium && $isActive)
                                Vous bénéficiez des analyses illimitées.
                            @elseif($plan === 'free' && $isActive)
                                Vous utilisez actuellement l'offre gratuite.
                            @else
                                Votre abonnement n'est pas actuellement actif.
                            @endif
                        </p>
                    </div>

                    {{-- Votre consommation quotidienne --}}
                    <div class="risk-chart-card">
                        <h3>Votre consommation quotidienne.</h3>

                        @if($isPremium && $isActive)

                        <div class="usage-number">Illimité</div>

                        <p class="muted">
                            Votre offre Premium ne comporte aucune limite quotidienne.
                        </p>

                        @elseif($plan === 'free' && $isActive)

                            <div class="usage-number">
                                {{ $analysesToday }} / {{ $dailyLimit }}
                            </div>

                            <p class="muted">
                                Analyses effectuées aujourd'hui.
                            </p>

                            <div class="progress">
                                <div class="progress-bar"
                                    style="width: {{ $usagePercent }}%;">
                                </div>
                            </div>

                            <p class="muted">
                                {{ $remainingAnalyses }} analyse(s) restante(s) aujourd'hui.
                            </p>

                        @else

                            <div class="usage-number">—</div>

                            <p class="muted">
                                Votre consommation n'est pas disponible.
                            </p>

                        @endif
                    </div>
                </div>

                <div class="cards">
                    <div class="card">
                        <span class="card-title">Total des analyses</span>
                        <strong>{{ $stats['total'] ?? 0 }}</strong>
                    </div>

                    <div class="card">
                        <span class="card-title">Score moyen de risque</span>
                        <strong>{{ number_format($stats['average_score'] ?? 0, 1) }}%</strong>
                    </div>

                    <div class="card low">
                        <span class="card-title">Risque faible</span>
                        <strong>{{ $stats['low'] ?? 0 }}</strong>
                    </div>

                    <div class="card medium">
                        <span class="card-title">Risque moyen</span>
                        <strong>{{ $stats['medium'] ?? 0 }}</strong>
                    </div>

                    <div class="card high">
                        <span class="card-title">Risque élevé</span>
                        <strong>{{ $stats['high'] ?? 0 }}</strong>
                    </div>

                    <div class="card critical">
                        <span class="card-title">Risque critique</span>
                        <strong>{{ $stats['critical'] ?? 0 }}</strong>
                    </div>
                </div>

                <div class="risk-charts-container">

                    {{-- Répartition des niveaux de risque --}}
                    <div class="risk-chart-card">
                        <h3>Répartition des niveaux de risque</h3>

                        @php
                            $riskTotal = (int) ($stats['total'] ?? 0);
                            $riskLevels = [
                                'low' => ['label' => 'Faible', 'count' => $stats['low'] ?? 0],
                                'medium' => ['label' => 'Moyen', 'count' => $stats['medium'] ?? 0],
                                'high' => ['label' => 'Élevé', 'count' => $stats['high'] ?? 0],
                                'critical' => ['label' => 'Critique', 'count' => $stats['critical'] ?? 0],
                            ];
                        @endphp

                        @if($riskTotal > 0)
                            @foreach($riskLevels as $level => $data)
                                @php
                                    $percentage = ($data['count'] / $riskTotal) * 100;
                                @endphp

                                <div class="risk-chart-row">
                                    <div class="risk-chart-label">
                                        <span>{{ $data['label'] }}</span>
                                        <strong>{{ $data['count'] }} ({{ round($percentage) }}%)</strong>
                                    </div>

                                    <div class="risk-chart-track">
                                        <div
                                            class="risk-chart-bar {{ $level }}"
                                            style="width: {{ $percentage }}%;"
                                        ></div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="risk-chart-empty">
                                Aucune analyse disponible pour le moment.
                            </p>
                        @endif
                    </div>

                    {{-- Évolution quotidienne --}}
                    <div class="risk-chart-card">
                        <h3>Évolution quotidienne des analyses</h3>

                        @php
                            $dailyMax = collect($dailyAnalyses ?? [])
                                ->max('total') ?: 1;
                        @endphp

                        @forelse($dailyAnalyses ?? [] as $day)
                            @php
                                $dailyCount = (int) ($day->total ?? 0);
                                $dailyWidth = ($dailyCount / $dailyMax) * 100;
                            @endphp

                            <div class="daily-chart-row">
                                <span class="daily-chart-date">
                                    {{ \Carbon\Carbon::parse($day->date)->format('d/m') }}
                                </span>

                                <div class="daily-chart-track">
                                    <div
                                        class="daily-chart-bar"
                                        style="width: {{ $dailyWidth }}%;"
                                    ></div>
                                </div>

                                <span class="daily-chart-count">
                                    {{ $dailyCount }}
                                </span>
                            </div>
                        @empty
                            <p class="daily-chart-empty">
                                Aucune analyse enregistrée cette semaine.
                            </p>
                        @endforelse
                    </div>

                </div>
            </section>

            {{-- Signaux détectés --}}
            <section class="signals">
                <div class="signal-card">
                    <span>⚠️ Signaux détectés</span>
                    <strong>{{ $totalSignals ?? 0 }}</strong>
                </div>
            </section>

            {{-- Filtre de l'historique --}}
            <div class="history-filter">
                <label for="riskFilter">Filtrer :</label>

                <select id="riskFilter">
                    <option value="{{ route('history') }}">Tous les risques</option>
                    <option value="{{ route('history', ['risk_level' => 'low']) }}">Faible</option>
                    <option value="{{ route('history', ['risk_level' => 'medium']) }}">Moyen</option>
                    <option value="{{ route('history', ['risk_level' => 'high']) }}">Élevé</option>
                    <option value="{{ route('history', ['risk_level' => 'critical']) }}">Critique</option>
                </select>
            </div>

            {{-- Dernières analyses --}}
            <section class="history">
                <h2>🕐 Dernières analyses</h2>

                <div class="history-list">
                    @forelse($recentAnalyses as $analysis)
                        @php
                            $level = strtolower($analysis->risk_level ?? 'low');

                            $levelLabels = [
                                'low' => 'Faible',
                                'medium' => 'Moyen',
                                'high' => 'Élevé',
                                'critical' => 'Critique',
                            ];

                            $levelLabel = $levelLabels[$level] ?? ucfirst($level);
                        @endphp

                        <a
                            href="{{ route('history.show', $analysis) }}"
                            class="history-item"
                            data-sender="{{ $analysis->sender }}"
                            data-subject="{{ $analysis->subject ?? 'Sans objet' }}"
                            data-score="{{ $analysis->risk_score }}"
                            data-level="{{ $levelLabel }}"
                            data-date="{{ $analysis->created_at->format('d/m/Y à H:i') }}"
                        >
                            <div class="history-info">
                                <div class="history-sender break-words">
                                    {{ $analysis->sender }}
                                </div>

                                <div class="history-subject break-words">
                                    {{ $analysis->subject ?: 'Sans objet' }}
                                </div>

                                <div class="history-date">
                                    {{ $analysis->created_at->format('d/m/Y à H:i') }}
                                </div>
                            </div>

                            <div class="history-score">
                                {{ $analysis->risk_score }}%
                            </div>

                            <span class="history-level level-{{ $level }}">
                                {{ $levelLabel }}
                            </span>
                        </a>
                    @empty
                        <p class="empty-history">
                            Aucune analyse enregistrée pour le moment.
                        </p>
                    @endforelse
                </div>

                <div class="history-footer">
                    <span style="color: #64748b; font-size: 13px;">
                        Affichage des dernières analyses
                    </span>

                    <a href="{{ route('history') }}">
                        Voir tout l'historique →
                    </a>
                </div>
            </section>

            {{-- Panneau de détail rapide --}}
            <section class="analysis-detail" id="analysisDetail">
                <div class="detail-header">
                    <h2>🔎 Détail de l'analyse</h2>
                    <button type="button" id="closeDetail" aria-label="Fermer">
                        ✕
                    </button>
                </div>

                <div id="detailContent"></div>
            </section>

            <section class="status">
                <p>
                    🛡️ MailShield est actif — vos analyses sont associées à votre compte.
                </p>
            </section>
        </main>
</div>

<script>

    const userMenuButton = document.getElementById('userMenuButton');
    const userDropdown = document.getElementById('userDropdown');

    userMenuButton.addEventListener('click', function (event) {
        event.stopPropagation();
        userDropdown.classList.toggle('active');
    });

    document.addEventListener('click', function (event) {
        if (!userDropdown.contains(event.target) &&
            !userMenuButton.contains(event.target)) {
            userDropdown.classList.remove('active');
        }
    });

    // Filtre de risque : redirige vers l'historique Laravel
    const riskFilter = document.getElementById('riskFilter');

    if (riskFilter) {
        riskFilter.addEventListener('change', function () {
            if (this.value) {
                window.location.href = this.value;
            }
        });
    }

    // Affichage du détail rapide d'une analyse
    const analysisDetail = document.getElementById('analysisDetail');
    const detailContent = document.getElementById('detailContent');
    const closeDetail = document.getElementById('closeDetail');

    document.querySelectorAll('.history-item').forEach(function (item) {
        item.addEventListener('click', function (event) {
            // Le lien continue vers la page de détail Laravel.
            // On affiche aussi un aperçu rapide avant la navigation.
            event.preventDefault();

            const sender = this.dataset.sender || 'Expéditeur inconnu';
            const subject = this.dataset.subject || 'Sans objet';
            const score = this.dataset.score || 0;
            const level = this.dataset.level || 'Inconnu';
            const date = this.dataset.date || '';

            detailContent.innerHTML = `
                <div class="detail-score">
                    <strong>${escapeHtml(score)}%</strong>
                    <span class="history-level">${escapeHtml(level)}</span>
                </div>

                <div class="detail-recommendation">
                    <strong>Expéditeur</strong>
                    <p>${escapeHtml(sender)}</p>
                    <strong style="display:block;margin-top:14px;">Objet</strong>
                    <p>${escapeHtml(subject)}</p>
                    <strong style="display:block;margin-top:14px;">Date</strong>
                    <p>${escapeHtml(date)}</p>
                </div>

                <a href="${this.href}"
                   style="color:#2563eb;font-weight:600;text-decoration:none;">
                    Consulter l'analyse complète →
                </a>
            `;

            analysisDetail.classList.add('visible');
            analysisDetail.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });
    });

    if (closeDetail) {
        closeDetail.addEventListener('click', function () {
            analysisDetail.classList.remove('visible');
        });
    }

    // Évite d'insérer directement du texte fourni par l'expéditeur dans le HTML.
    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }
</script>
</body>
</html>