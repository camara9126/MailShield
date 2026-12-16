
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Administration - MailShield</title>
    <link rel="icon" href="{{ asset('logo/logo.png') }}">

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
            background: white;
            color: white;
            /* border-radius: 20px; */
            /* margin-bottom: 20px; */
            padding: 15px;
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
            background: #172554;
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
            width: 30px;
            height: 30px;
            background: linear-gradient(135deg, #111827, #1f2937);
            color: white;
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
        
        /* RESPONSIVE */
        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="header-actions">

        <div>
            <div>
                <a href="{{ route('dashboard') }}">
                    <span class="text-xl font-bold text-blue-700"><img src="{{ asset('logo/logo.png') }}" width="40" alt=""></span>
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
 
        <!-- Gestion des statistiques -->
        <main class="max-w-7xl mx-auto p-8">

            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                Tableau de bord
            </h2>

            <p class="text-gray-500 mb-8">
                Vue générale de l'activité de MailShield.
            </p>

            <!-- Gestion des utilisateurs -->
            <div class="bg-white rounded-xl shadow mt-10 overflow-hidden mb-10">

                <div class="px-6 py-5 border-b">
                    <h3 class="text-lg font-bold text-gray-800">
                        Gestion des utilisateurs
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Liste des utilisateurs inscrits sur MailShield.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    @if(session('success'))
                        <div class="bg-green-100 text-green-700 px-5 py-3 rounded-lg mt-6">
                            {{ session('success') }}
                        </div>
                    @endif
                    <table class="w-full text-left">

                        <thead class="bg-gray-50 text-gray-500 text-sm">
                            <tr>
                                <th class="px-6 py-4">Nom</th>
                                <th class="px-6 py-4">Adresse e-mail</th>
                                <th class="px-6 py-4">Plan</th>
                                <th class="px-6 py-4">Statut</th>
                                <th class="px-6 py-4">Date d'inscription</th>
                                <th class="px-6 py-4">Date de Fin</th>
                                <th class="px-6 py-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($testers as $user)
                                
                                <tr class="hover:bg-gray-50 transition">

                                    {{-- Nom --}}
                                    <td class="px-6 py-4 font-medium text-gray-800">
                                        {{ $user->name }}
                                    </td>

                                    {{-- Adresse e-mail --}}
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $user->email }}
                                    </td>

                                    {{-- Plan --}}
                                    <td class="px-6 py-4">
                                        @php
                                            $subscription = $user->subscriptions
                                                ->where('status', 'active')
                                                ->where('ends_at', '>', now())
                                                ->sortByDesc('ends_at')
                                                ->first();

                                            $planName = $subscription?->plan ?? 'Aucun plan';
                                        @endphp

                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            {{ strtolower($planName) === 'premium'
                                                ? 'bg-purple-100 text-purple-700'
                                                : 'bg-gray-100 text-gray-600' }}">
                                            {{ $planName }}
                                        </span>
                                    </td>

                                    {{-- Statut --}}
                                    <td class="px-6 py-4">
                                        @if($subscription)
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Actif
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Inactif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Date d'inscription --}}
                                    <td class="px-6 py-4 text-gray-600 text-sm">
                                        {{ $subscription?->starts_at
                                            ? \Carbon\Carbon::parse($subscription->starts_at)->format('d/m/Y')
                                            : '—' }}
                                    </td>

                                    {{-- Date de fin --}}
                                    <td class="px-6 py-4 text-gray-600 text-sm">
                                        {{ $subscription?->ends_at
                                            ? \Carbon\Carbon::parse($subscription->ends_at)->format('d/m/Y')
                                            : '—' }}
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <form method="POST"
                                                action="{{ route('admin.testers.toggle', $user->id) }}"
                                                onsubmit="return confirm('Etes-vous sur de vouloir confirmer cette action ?')">
                                                
                                                @csrf
                                                @method('PATCH')

                                                @if($user->is_active)
                                                    <button type="submit"
                                                        class="bg-red-100 text-red-700 px-2 py-2 rounded-lg text-sm font-semibold hover:bg-red-200">
                                                        Désactiver
                                                    </button>
                                                @else
                                                    <button type="submit"
                                                        class="bg-green-100 text-green-700 px-2 py-2 rounded-lg text-sm font-semibold hover:bg-green-200">
                                                        Activer
                                                    </button>
                                                @endif

                                            </form>
                                            <!-- <a href="#"
                                            class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                                Voir
                                            </a>

                                            <a href="#"
                                            class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                                                Modifier
                                            </a> -->

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                        Aucun utilisateur trouvé.
                                    </td>
                                </tr>

                            @endforelse
                        </tbody>
                    </table>

                </div>

            </div>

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
