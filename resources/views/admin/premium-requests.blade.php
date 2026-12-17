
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
                    <h1>Gestion des paiements Premium</h1>
                    <p>Liste des demandes de paiement Premium à valider.</p>
                </div>

                <a href="{{ route('admin.dashboard') }}" class="back-link">
                    <i class="bi bi-arrow-left"></i>
                    Retour au tableau de bord
                </a>
            </div>

            <!-- Gestion des utilisateurs -->
            <div class="bg-white rounded-xl shadow mt-10 overflow-hidden mb-10">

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
                                <th class="px-6 py-4">Moyen de paiement</th>
                                <th class="px-6 py-4">Montant</th>
                                <th class="px-6 py-4">Référence</th>
                                <th class="px-6 py-4">Date Soumission</th>
                                <th class="px-6 py-4">Statut</th>
                                <th class="px-6 py-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">

                            @forelse($payments as $payment)

                                <tr class="hover:bg-gray-50 transition">

                                    {{-- Nom --}}
                                    <td class="px-6 py-4 font-medium text-gray-800">
                                        {{ $payment->user?->name ?? 'Utilisateur inconnu' }}
                                    </td>

                                    {{-- Adresse e-mail --}}
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $payment->user?->email ?? '—' }}
                                    </td>

                                    {{-- Moyen de paiement --}}
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold
                                            {{ $payment->payment_method === 'wave'
                                                ? 'bg-blue-100 text-blue-700'
                                                : 'bg-orange-100 text-orange-700' }}">
                                            {{ $payment->payment_method === 'wave'
                                                ? 'Wave'
                                                : 'Orange Money' }}
                                        </span>
                                    </td>

                                    {{-- Montant --}}
                                    <td class="px-6 py-4 font-semibold text-gray-800">
                                        {{ number_format($payment->price, 0, ',', ' ') }} FCFA
                                    </td>

                                    {{-- Référence --}}
                                    <td class="px-6 py-4 text-gray-600 font-mono text-sm">
                                        {{ $payment->payment_reference ?? '—' }}
                                    </td>

                                    {{-- Date de soumission --}}
                                    <td class="px-6 py-4 text-gray-600 text-sm">
                                        {{ $payment->updated_at?->format('d/m/Y à H:i') ?? '—' }}
                                    </td>

                                    {{-- Statut --}}
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                            À vérifier
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-6 py-4">
                                        <form method="POST"
                                            action="{{ route('admin.subscriptions.confirm-payment', $payment->id) }}"
                                            onsubmit="return confirm('Confirmer la réception de ce paiement ?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="bg-green-100 text-green-700 px-3 py-2 rounded-lg text-sm font-semibold hover:bg-green-200">
                                                Confirmer
                                            </button>

                                        </form>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-gray-500">
                                        Aucun paiement Premium en attente de vérification.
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
