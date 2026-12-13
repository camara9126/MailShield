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
            gap: 20px;
            background: #172554;
            color: white;
            /* border-radius: 20px; */
            /* margin-bottom: 30px; */
            padding: 28px;
            /* overflow: hidden; */
            box-shadow: 0 10px 30px rgba(15, 23, 42, .15);
        }

        .header h1 {
            position: relative;
            z-index: 1;
            margin: 0 0 8px;
            font-size: 30px;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .header p {
            position: relative;
            z-index: 1;
            margin: 0;
            color: #cbd5e1;
            font-size: 14px;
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

            .history-filter {
                justify-content: space-between;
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

        <div class="min-h-screen bg-gray-50 py-6 sm:py-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                {{-- En-tête de la page --}}
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-gray-800">
                        Mes analyses
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Consultez les résultats et identifiez rapidement les emails à risque.
                    </p>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded-lg">
                    {{ session('success') }}
                    </div>
                @endif

                {{-- Recherche et filtres --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6 mb-6">

                    <form method="GET" action="{{ route('history') }}"
                        class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Rechercher un expéditeur
                            </label>

                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ex : contact@example.com"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Niveau de risque
                            </label>

                            <select id="riskFilter" name="risk_level" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 mb-3 text-center">

                                <option value="">Tous les niveaux</option>
                                <option value="low" @selected(request('risk_level') === 'low')>Faible</option>
                                <option value="medium" @selected(request('risk_level') === 'medium')>Moyen</option>
                                <option value="high" @selected(request('risk_level') === 'high')>Élevé</option>
                                <option value="critical" @selected(request('risk_level') === 'critical')>Critique</option>

                            </select>

                            <div class="flex flex-col sm:w-auto items-end gap-2">
                                <button type="submit"
                                    class=" sm:flex-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-2.5 text-sm font-semibold transition mt-2">
                                    Filtrer
                                </button>

                                <a href="{{ route('history') }}"
                                    class="sm:w-auto text-center px-4 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                                    Réinitialiser
                                </a>
                            </div>
                        </div>



                    </form>
                </div>

                {{-- Liste des analyses --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                    <div class="p-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">
                                Résultats des analyses
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $analyses->total() }} analyse(s) trouvée(s)
                            </p>
                        </div>
                    </div>

                    @if($analyses->isEmpty())

                        <div class="p-10 sm:p-14 text-center">

                            <div class="text-4xl mb-4">📭</div>

                            <h4 class="text-lg font-semibold text-gray-800">
                                Aucune analyse trouvée
                            </h4>

                            <p class="text-sm text-gray-500 mt-2">
                                Aucune analyse ne correspond à votre recherche.
                            </p>

                            @if(request()->hasAny(['search', 'risk_level']))
                                <a href="{{ route('history') }}"
                                    class="inline-block mt-5 text-sm font-semibold text-blue-600 hover:text-blue-800">
                                    Effacer les filtres
                                </a>
                            @endif

                        </div>

                    @else

                        <div class="divide-y divide-gray-100">

                            @foreach($analyses as $analysis)

                                @php
                                    $colors = [
                                        'low' => 'bg-green-100 text-green-700',
                                        'medium' => 'bg-yellow-100 text-yellow-700',
                                        'high' => 'bg-orange-100 text-orange-700',
                                        'critical' => 'bg-red-100 text-red-700',
                                    ];

                                    $labels = [
                                        'low' => 'Faible',
                                        'medium' => 'Moyen',
                                        'high' => 'Élevé',
                                        'critical' => 'Critique',
                                    ];
                                @endphp

                                <a href="{{ route('history.show', $analysis->id) }}"
                                    class="block p-5 sm:px-6 sm:py-5 hover:bg-blue-50 transition">

                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                                        {{-- Informations email --}}
                                        <div class="min-w-0 flex-1">

                                            <div class="flex items-center gap-2">
                                                <span class="text-gray-400">✉</span>

                                                <p class="font-semibold text-gray-800 break-words">
                                                    {{ $analysis->sender ?? 'Expéditeur inconnu' }}
                                                </p>
                                            </div>

                                            <p class="text-sm text-gray-500 mt-2 break-words">
                                                {{ $analysis->subject ?? 'Sans objet' }}
                                            </p>

                                            <p class="text-xs text-gray-400 mt-2">
                                                {{ $analysis->created_at?->format('d/m/Y à H:i') ?? '-' }}
                                            </p>

                                        </div>

                                        {{-- Score et niveau de risque --}}
                                        <div class="flex items-center justify-between sm:justify-end gap-4">

                                            <div class="text-right">
                                                <p class="text-xs text-gray-400 mb-1">
                                                    Score de risque
                                                </p>

                                                <p class="text-lg font-bold text-gray-800">
                                                    {{ $analysis->risk_score }}/100
                                                </p>
                                            </div>

                                            <span class="px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap {{ $colors[$analysis->risk_level] ?? 'bg-gray-100 text-gray-700' }}">
                                                {{ $labels[$analysis->risk_level] ?? 'Inconnu' }}
                                            </span>

                                            <span class="text-gray-400 text-lg hidden sm:block">
                                                →
                                            </span>

                                        </div>

                                    </div>

                                </a>

                            @endforeach

                        </div>

                        {{-- Pagination --}}
                        @if($analyses->hasPages())
                            <div class="p-5 sm:p-6 border-t border-gray-100">
                                {{ $analyses->withQueryString()->links() }}
                            </div>
                        @endif

                    @endif

                </div>

                {{-- Pied de page --}}
                <div class="mt-5 text-center text-xs text-gray-400">
                    MailShield — Protection et analyse des emails
                </div>

            </div>
        </div>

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
