
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MailShield — Détail de l'analyse</title>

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
            gap: 20px;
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
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px 40px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            color: #172554;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #64748b;
            font-size: 14px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: white;
            border: 1px solid #dbe3ef;
            padding: 10px 15px;
            border-radius: 9px;
            color: #2563eb;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .back-link:hover {
            background: #eff6ff;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 22px;
            border: 1px solid #e8edf5;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 22px;
        }

        .email-info {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .info-item {
            min-width: 0;
        }

        .info-label {
            color: #94a3b8;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .info-value {
            color: #334155;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .risk-result {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .score-label {
            color: #94a3b8;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .score {
            font-size: 42px;
            font-weight: 800;
            color: #172554;
        }

        .score small {
            font-size: 19px;
            color: #94a3b8;
            font-weight: 500;
        }

        .risk-badge {
            padding: 9px 17px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .risk-low {
            background: #dcfce7;
            color: #15803d;
        }

        .risk-medium {
            background: #fef3c7;
            color: #a16207;
        }

        .risk-high {
            background: #ffedd5;
            color: #c2410c;
        }

        .risk-critical {
            background: #fee2e2;
            color: #b91c1c;
        }

        .risk-unknown {
            background: #f1f5f9;
            color: #475569;
        }

        .progress-track {
            height: 12px;
            width: 100%;
            background: #edf1f7;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            border-radius: 20px;
            transition: width 0.4s ease;
        }

        .bar-low {
            background: #22c55e;
        }

        .bar-medium {
            background: #eab308;
        }

        .bar-high {
            background: #f97316;
        }

        .bar-critical {
            background: #ef4444;
        }

        .bar-unknown {
            background: #94a3b8;
        }

        .summary {
            background: #f8fafc;
            border: 1px solid #e8edf5;
            border-radius: 10px;
            padding: 17px;
            margin-top: 23px;
        }

        .summary-title {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }

        .summary-text {
            font-size: 14px;
            color: #64748b;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .signals-header {
            margin-bottom: 0;
            border-bottom: 1px solid #edf1f5;
        }

        .signals-description {
            color: #94a3b8;
            font-size: 13px;
            margin-top: -13px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .signal-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding: 19px 0;
            border-bottom: 1px solid #edf1f5;
        }

        .signal-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .signal-category {
            font-size: 14px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
        }

        .signal-message {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .signal-points {
            background: #eff6ff;
            color: #2563eb;
            padding: 7px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .detail-actions {
            margin-top: 24px;
            display: flex;
            justify-content: flex-end;
        }

        .delete-analysis-button {
            padding: 10px 16px;
            border: 1px solid #dc2626;
            border-radius: 8px;
            background: #fff;
            color: #dc2626;
            font-weight: 600;
            cursor: pointer;
        }

        .empty-state {
            padding: 35px 15px;
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            padding: 20px;
        }

        @media (max-width: 650px) {
            .header {
                padding: 17px 20px;
            }

            .header-content {
                align-items: flex-start;
                flex-direction: column;
                gap: 13px;
            }

            .header {
                gap: 15px;
            }

            .container {
                margin-top: 25px;
                padding: 0 14px 30px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading h1 {
                font-size: 22px;
            }

            .card {
                padding: 19px;
                border-radius: 12px;
            }

            .email-info {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .risk-result {
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
            }

            .score {
                font-size: 36px;
            }

            .signal-item {
                flex-direction: column;
                gap: 12px;
            }

            .signal-points {
                align-self: flex-start;
            }
        }

        @media (min-width: 651px) and (max-width: 900px) {
            .container {
                max-width: 850px;
            }

            .email-info {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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

        <main class="container">

            {{-- TITRE DE LA PAGE --}}
            <div class="page-heading">
                <div>
                    <h1>Détail de l'analyse</h1>
                    <p>Résultat de l'analyse de sécurité de votre email.</p>
                </div>

                <a href="{{ route('history') }}" class="back-link">
                    ← Retour à l'historique
                </a>
            </div>

            @php
                $colors = [
                    'low' => 'risk-low',
                    'medium' => 'risk-medium',
                    'high' => 'risk-high',
                    'critical' => 'risk-critical',
                ];

                $labels = [
                    'low' => 'Faible',
                    'medium' => 'Moyen',
                    'high' => 'Élevé',
                    'critical' => 'Critique',
                ];

                $barColors = [
                    'low' => 'bar-low',
                    'medium' => 'bar-medium',
                    'high' => 'bar-high',
                    'critical' => 'bar-critical',
                ];

                $riskLevel = $analysis->risk_level;
                $score = min(100, max(0, (int) $analysis->risk_score));
            @endphp

            {{-- INFORMATIONS EMAIL --}}
            <section class="card">

                <h2 class="card-title">Informations de l'email</h2>

                <div class="email-info">

                    <div class="info-item">
                        <p class="info-label">EXPÉDITEUR</p>
                        <p class="info-value">
                            {{ $analysis->sender ?? 'Inconnu' }}
                        </p>
                    </div>

                    <div class="info-item">
                        <p class="info-label">NOM DE L'EXPÉDITEUR</p>
                        <p class="info-value">
                            {{ $analysis->sender_name ?? 'Non renseigné' }}
                        </p>
                    </div>

                    <div class="info-item">
                        <p class="info-label">SUJET</p>
                        <p class="info-value">
                            {{ $analysis->subject ?? 'Sans objet' }}
                        </p>
                    </div>

                    <div class="info-item">
                        <p class="info-label">DATE D'ANALYSE</p>
                        <p class="info-value">
                            {{ $analysis->created_at?->format('d/m/Y à H:i') ?? '-' }}
                        </p>
                    </div>
                    

                </div>

            </section>

            {{-- RESULTAT DE SECURITE --}}
            <section class="card">

                <h2 class="card-title">Résultat de sécurité</h2>

                <div class="risk-result">

                    <div>
                        <p class="score-label">Score de risque</p>

                        <p class="score">
                            {{ $analysis->risk_score }}<small>/100</small>
                        </p>
                    </div>

                    <span class="risk-badge {{ $colors[$riskLevel] ?? 'risk-unknown' }}">
                        Risque {{ $labels[$riskLevel] ?? 'Inconnu' }}
                    </span>

                </div>

                <div class="progress-track">
                    <div
                        class="progress-bar {{ $barColors[$riskLevel] ?? 'bar-unknown' }}"
                        style="width: {{ $score }}%">
                    </div>
                </div>

                @if($analysis->summary)

                    <div class="summary">

                        <p class="summary-title">
                            Résumé de l'analyse
                        </p>

                        <p class="summary-text">
                            {{ $analysis->summary }}
                        </p>

                    </div>

                @endif

            </section>

            {{-- SIGNAUX DETECTES --}}
            <section class="card">

                <div class="signals-header">
                    <h2 class="card-title">Signaux détectés</h2>

                    <p class="signals-description">
                        Indicateurs ayant contribué à l'évaluation du risque.
                    </p>
                </div>

                @if($analysis->signals->isEmpty())

                    <div class="empty-state">
                        Aucun signal particulier enregistré.
                    </div>

                @else

                    <div>

                        @foreach($analysis->signals as $signal)

                            <div class="signal-item">

                                <div>
                                    <p class="signal-category">
                                        {{ $signal->category }}
                                    </p>

                                    <p class="signal-message">
                                        {{ $signal->message }}
                                    </p>
                                </div>

                                <span class="signal-points">
                                    +{{ $signal->points }} points
                                </span>

                            </div>

                        @endforeach

                    </div>

                @endif

                <div class="detail-actions">
                    <form action="{{ route('history.destroy', $analysis->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-analysis-button">
                            🗑️ Supprimer cette analyse
                        </button>
                    </form>
                    
                </div>

            </section>

        </main>
    </div>

    <footer class="footer">
        MailShield — Protection et analyse des emails
    </footer>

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