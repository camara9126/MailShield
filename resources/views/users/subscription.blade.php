
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mon abonnement — MailShield</title>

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

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            margin-bottom: 8px;
            font-size: 28px;
        }

        .subtitle {
            color: #718096;
            margin-bottom: 30px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.5;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            border: 1px solid #e5eaf1;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }

        .card h3 {
            font-size: 17px;
            margin-bottom: 18px;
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

        .premium-card {
            background: #101b35;
            color: white;
            border-radius: 14px;
            padding: 30px;
            margin-bottom: 25px;
        }

        .premium-card p {
            color: #cbd5e1;
            line-height: 1.7;
            margin: 12px 0 20px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 25px;
        }

        .feature {
            font-size: 14px;
            color: #e2e8f0;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .details {
            line-height: 2;
            font-size: 14px;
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
                grid-template-columns: 1fr;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .page-title {
                font-size: 23px;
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

        <main class="dashboard">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">
                    {{ session('info') }}
                </div>
            @endif

            <h1 class="page-title">Mon abonnement</h1>

            <p class="subtitle">
                Consultez votre offre et gérez votre utilisation de MailShield.
            </p>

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

                $usagePercent = $dailyLimit > 0
                    ? min(100, ($analysesToday / $dailyLimit) * 100)
                    : 0;

            @endphp

            <!-- Demande de paiement en attente -->
            @if($pendingSubscription && $pendingSubscription->status === 'payment_pending')

                <section class="card" style="margin-bottom: 25px;">

                    <h3>💳 Confirmer votre paiement Premium</h3>

                    <p class="muted" style="margin-bottom: 15px;">
                        Vous avez sélectionné
                        <strong>
                            {{ $pendingSubscription->payment_method === 'wave' ? 'Wave' : 'Orange Money' }}
                        </strong>
                        pour votre abonnement Premium de
                        <strong>2 000 FCFA</strong>.
                    </p>

                    <p class="muted" style="margin-bottom: 15px;">
                        Après avoir effectué votre paiement, saisissez votre référence
                        de transaction ci-dessous.
                    </p>

                    <form method="POST" action="{{ route('subscription.payment-reference') }}">

                        @csrf

                        <label for="payment_reference" style="display:block; margin-bottom:8px; font-weight:600;">
                            Référence de transaction
                        </label>

                        <input
                            type="text"
                            id="payment_reference"
                            name="payment_reference"
                            value="{{ old('payment_reference') }}"
                            placeholder="Exemple : OM123456789"
                            required
                            minlength="5"
                            maxlength="100"
                            style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:8px; margin-bottom:12px;"
                        >

                        @error('payment_reference')
                            <p style="color:#dc2626; font-size:13px; margin-bottom:12px;">
                                {{ $message }}
                            </p>
                        @enderror

                        <button type="submit" class="btn">
                            Envoyer ma référence
                        </button>

                    </form>

                </section>

            @elseif($pendingSubscription && $pendingSubscription->status === 'verification_pending')

                <section class="card" style="margin-bottom: 25px;">

                    <h3>⏳ Paiement en cours de vérification</h3>

                    <p class="muted">
                        Votre référence de transaction a bien été reçue.
                        Notre équipe procède actuellement à la vérification de votre paiement.
                    </p>

                    <p style="margin-top:12px;">
                        <strong>Référence :</strong>
                        {{ $pendingSubscription->payment_reference }}
                    </p>

                </section>

            @endif  

            <!-- Rappel d'expiration du Premium -->
            @if($isPremium && $premiumDaysRemaining !== null)

                <section class="">
                    <div style="margin-top: 20px; margin-bottom: 20px; padding: 10px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px;">
                    
                        <h2 style="color: #1e40af; margin-bottom: 8px;">⏳ Votre abonnement Premium expire bientôt</h2>
                        <p style="color: #1e40af; margin-bottom: 15px;">
                            Votre abonnement Premium est actif, mais il expirera dans <b>{{ $premiumDaysRemaining }} jour(s)</b>.
                            Pour continuer à bénéficier des avantages Premium, veuillez renouveler votre abonnement.
                        </p>
                        
                        <form method="POST" action="{{ route('subscription.request-premium') }}">
                            @csrf

                            <button type="submit" class="btn"
                            style="display: inline-block; background: #2563eb; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">
                            Renouveler  Mon abonnement Premium
                            </button>

                           
                        </form>
                    </div>
                </section>

            @endif

            <section class="cards">

                <div class="card">

                    <h3>Votre offre actuelle</h3>

                    <div class="plan-name">
                        {{ ucfirst($plan) }}
                    </div>

                    <span class="status {{ $isActive ? '' : (($statusLabel === 'En attente') ? 'pending' :  'inactive') }}">
                        {{ $statusLabel }}
                    </span>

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

                <div class="card">

                    <h3>Votre consommation quotidienne</h3>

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
            </section>

            
            @if(!$isPremium)

                <section class="premium-card">

                    <h2>🚀 Passez à MailShield Premium</h2>

                    <p>
                        Profitez d'une protection renforcée sans limite quotidienne
                        d'analyse de vos emails.
                    </p>

                    <div class="features">

                        <div class="feature">✓ Analyses illimitées</div>
                        <div class="feature">✓ Accès sans quota quotidien</div>
                        <div class="feature">✓ Protection continue</div>
                        <div class="feature">✓ Suivi de vos analyses</div>

                    </div>
                    
                    @if($pendingSubscription && $pendingSubscription->status === 'payment_pending')
                        <p class="muted" style="background-color: #1e40af; color: white;">
                            Vous avez déjà une demande Premium en attente de paiement.
                            Veuillez compléter le paiement pour activer votre abonnement.
                        </p>
                    @elseif($pendingSubscription && $pendingSubscription->status === 'verification_pending')
                        <p class="muted" style="background-color: #1e40af; color: white;">
                            Votre demande Premium est en cours de vérification.
                            Veuillez patienter pendant que nous confirmons votre paiement.
                        </p>
                    @else
                        <form method="POST" action="{{ route('subscription.request-premium') }}">
                            @csrf

                            <button type="submit" class="btn">
                                Demander Premium
                            </button>
                        </form>
                    @endif

                </section>

            @endif

            <section class="card">

                <h3>Détails de votre abonnement</h3>

                <div class="details">

                    <p>
                        <strong>Formule :</strong>
                        {{ ucfirst($plan) }}
                    </p>

                    <p>
                        <strong>Mensualité :</strong>
                        {{ $price }} FCFA
                    </p>

                    <p>
                        <strong>Statut :</strong>
                        {{ $statusLabel }}
                    </p>

                    <p>
                        <strong>Date de début :</strong>
                        {{ $subscription?->starts_at?->format('d/m/Y') ?? 'Non définie' }}
                    </p>

                    <p>
                        <strong>Date de fin :</strong>
                        {{ $subscription?->ends_at?->format('d/m/Y') ?? 'Sans expiration définie' }}
                    </p>

                </div>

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
    </script>
</body>
</html>
