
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
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 15px 35px;
            background: white;
            box-shadow: 0 4px 20px rgba(15, 23, 42, .07);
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
            gap: 10px;
            padding: 8px 13px;
            background: #172554;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            background: #2563eb;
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

                .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 28px;
        }

        .page-header h1 {
            margin: 0 0 8px;
            font-size: 27px;
            font-weight: 800;
            color: #172554;
        }

        .page-header p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            color: #1d4ed8;
            background: white;
            border: 1px solid #dbeafe;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .back-link:hover {
            background: #eff6ff;
        }

        .filters {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 15px;
            padding: 12px;
            align-items: end;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            color: #475569;
            font-size: 13px;
            font-weight: 700;
        }

        .field-control {
            width: 100%;
            height: 45px;
            padding: 0 13px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            outline: none;
            color: #334155;
            font-size: 13px;
            transition: .2s;
        }

        .field-control:focus {
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 3px rgba(37,99,235,.09);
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
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-blue-700 text-lg font-bold">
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

            <div class="page-header">
                <div>
                    <h1>Gestion des utilisateurs</h1>
                    <p>Liste de tous les utilisateurs inscrits sur MailShield.</p>
                </div>

                <a href="{{ route('admin.dashboard') }}" class="back-link">
                    <i class="bi bi-arrow-left"></i>
                    Retour au tableau de bord
                </a>
            </div>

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

                        <form action="{{ route('admin.utilisateurs') }}" method="GET">

                            <div class="filters">

                                <div class="field">
                                    <label>Recherche</label>
                                    <input type="text" name="search" class="field-control" value="{{ request('search') }}" placeholder="Nom, email ..." >
                                </div>
                            </div>
                        </form>

                        <thead class="bg-gray-50 text-gray-500 text-sm">
                            <tr>
                                <th class="px-6 py-4">Nom</th>
                                <th class="px-6 py-4">Adresse e-mail</th>
                                <th class="px-6 py-4">Plan</th>
                                <th class="px-6 py-4">Statut</th>
                                <th class="px-6 py-4">Verification</th>
                                <th class="px-6 py-4">Date d'inscription</th>
                                <th class="px-6 py-4">Debut abonnement</th>
                                <th class="px-6 py-4">Fin abonnement</th>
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
                                                ->where('ends_at', '>', now())
                                                ->sortByDesc('ends_at')
                                                ->first();

                                            $planName = $subscription?->plan ?? $subscriptions?->status ;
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
                                        @if($user->isActive())
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Actif
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Inactif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Verification Email --}}
                                    <td class="px-6 py-4">
                                        @if($user->email_verified_at !== NULL)
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Verifie
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Non verifie
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Date d'inscription --}}
                                    <td class="px-6 py-4 text-gray-600 text-sm">
                                        {{ $user->created_at->format('d/m/Y') }}
                                    </td>

                                    {{-- Debut abonnement --}}
                                    <td class="px-6 py-4 text-gray-600 text-sm">
                                        {{ $subscription?->starts_at
                                            ? \Carbon\Carbon::parse($subscription->starts_at)->format('d/m/Y')
                                            : '-' }}
                                    </td>

                                    {{-- Fin abonnement --}}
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

                        @if($testers->hasPages())
                        <div class="pagination-wrapper">
                            {{ $testers->links() }}
                        </div>
                    @endif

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
