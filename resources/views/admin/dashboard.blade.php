
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Administration - MailShield</title>
    <link rel="icon" href="{{ asset('logo/logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            width: 100%;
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
            background: #172554;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 9px 13px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .user-menu-button:hover {
            background: #172554;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            background: #172554;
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
                
                <a href="">
                    Utilisateurs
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

                        @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-4 mt-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mt-6">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mt-6">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif         

            <!-- <div class="cards grid grid-cols-2 sm:grid-cols-2 lg:grid-cols- gap-6">

                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-sm text-gray-500">Total des Utilisateurs</p>
                    <h3 class="text-3xl font-bold text-blue-700 mt-2">
                        {{ $stats['total_users'] }}
                    </h3>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-sm text-gray-500">Utilisateurs actifs</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-2">
                        {{ $stats['active_users'] }}
                    </h3>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-sm text-gray-500">Invitations en attente</p>
                    <h3 class="text-3xl font-bold text-orange-500 mt-2">
                        {{ $stats['pending_invitations'] }}
                    </h3>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-sm text-gray-500">Analyses enregistrées</p>
                    <h3 class="text-3xl font-bold text-purple-700 mt-2">
                        {{ $stats['total_analyses'] }}
                    </h3>
                </div>

            </div> -->

            <!-- Statistiques commerciales -->
            <div class="cards mt-10">

                <h3 class="text-xl font-bold text-gray-800 mb-5">
                    Statistiques commerciales
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-5 gap-5">

                    <div class="bg-white rounded-xl shadow p-5">
                        <p class="text-sm text-gray-500">Abonnements Free actifs</p>
                        <h3 class="text-3xl font-bold text-gray-700 mt-2">
                            <a href="{{ route('admin.subscriptions.free') }}" class="text-gray-700 hover:text-gray-900">
                                {{ $commercialStats['active_free'] }}
                            </a>
                        </h3>
                    </div>

                    <div class="bg-white rounded-xl shadow p-5">
                        <p class="text-sm text-gray-500">Abonnements Premium actifs</p>
                        <h3 class="text-3xl font-bold text-blue-700 mt-2">
                            <a href="{{ route('admin.subscriptions.premium') }}" class="text-blue-700 hover:text-blue-900">
                                {{ $commercialStats['active_premium'] }}
                            </a>
                        </h3>
                    </div>

                    <div class="bg-white rounded-xl shadow p-5">
                        <p class="text-sm text-gray-500">Paiements en attente</p>
                        <h3 class="text-3xl font-bold text-orange-600 mt-2">
                            <a href="{{ route('admin.subscriptions.pending-payments') }}" class="text-orange-600 hover:text-orange-800">
                                {{ $commercialStats['pending_payments'] }}
                            </a>
                        </h3>
                    </div>

                    <div class="bg-white rounded-xl shadow p-5">
                        <p class="text-sm text-gray-500">Paiements à valider</p>
                        <h3 class="text-3xl font-bold text-orange-600 mt-2">
                            <a href="{{ route('admin.subscriptions.premium-requests') }}" class="text-orange-600 hover:text-orange-800">
                                {{ $commercialStats['verification_pending'] }}
                            </a>
                        </h3>
                    </div>

                    <div class="bg-white rounded-xl shadow p-5">
                        <p class="text-sm text-gray-500">Revenus générés</p>
                        <h3 class="text-3xl font-bold text-green-600 mt-2">
                            {{ number_format($commercialStats['total_revenue'], 0, ',', ' ') }} FCFA
                        </h3>
                    </div>

                </div>

            </div>

            <!-- Statistiques de sécurité -->
            <div class=" cards mt-10">

                <h3 class="text-xl font-bold text-gray-800 mb-5">
                    Statistiques de sécurité
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-5 gap-5">

                    <div class="bg-white rounded-xl shadow p-5">
                        <p class="text-sm text-gray-500">Score moyen</p>
                        <h3 class="text-3xl font-bold text-blue-700 mt-2">
                            {{ number_format($averageScore, 1) }}/100
                        </h3>
                    </div>

                    <div class="bg-white rounded-xl shadow p-5">
                        <p class="text-sm text-gray-500">Risque faible</p>
                        <h3 class="text-3xl font-bold text-green-600 mt-2">
                            {{ $analysisStats['low'] ?? 0 }}
                        </h3>
                    </div>

                    <div class="bg-white rounded-xl shadow p-5">
                        <p class="text-sm text-gray-500">Risque moyen</p>
                        <h3 class="text-3xl font-bold text-yellow-600 mt-2">
                            {{ $analysisStats['medium'] ?? 0 }}
                        </h3>
                    </div>

                    <div class="bg-white rounded-xl shadow p-5">
                        <p class="text-sm text-gray-500">Risque élevé</p>
                        <h3 class="text-3xl font-bold text-orange-600 mt-2">
                            {{ $analysisStats['high'] ?? 0 }}
                        </h3>
                    </div>

                    <div class="bg-white rounded-xl shadow p-5">
                        <p class="text-sm text-gray-500">Risque critique</p>
                        <h3 class="text-3xl font-bold text-red-600 mt-2">
                            {{ $analysisStats['critical'] ?? 0 }}
                        </h3>
                    </div>

                </div>

            </div>

            <!-- Évolution des analyses -->
            <div class="bg-white rounded-xl shadow p-6 mt-10">

                <h3 class="text-xl font-bold text-gray-800 mb-5">
                    Évolution des analyses (7 derniers jours)
                </h3>

                <div class="relative w-full" style="height: 320px;">
                    <canvas id="dailyAnalysesChart"></canvas>
                </div>

            </div>

            <!-- Gestion des demandes Premium -->
            <div class="bg-white rounded-xl shadow mt-10 overflow-hidden">

                <div class="px-6 py-5 border-b">
                    <h3 class="text-lg font-bold text-gray-800">
                        Demandes d'abonnement Premium
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Consultez les demandes et gérez les paiements des utilisateurs.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">

                        <thead class="bg-gray-50 text-gray-500 text-sm">
                            <tr>
                                <th class="px-6 py-4">Utilisateur</th>
                                <th class="px-6 py-4">Date de demande</th>
                                <th class="px-6 py-4">Statut</th>
                                <th class="px-6 py-4">Lien de paiement</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($premiumRequests as $request)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-800">
                                            {{ $request->user->name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $request->user->email }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $request->created_at->format('d/m/Y à H:i') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($request->status === 'pending')
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-700">
                                                Nouvelle demande
                                            </span>
                                        @elseif($request->status === 'payment_pending')
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                                Paiement en attente
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($request->status === 'pending')

                                            <form method="POST"
                                                action="{{ route('admin.subscriptions.send-payment-link', $request->id) }}"
                                                class="flex flex-col gap-2 min-w-64">

                                                @csrf
                                                @method('PATCH')

                                                <input
                                                    type="url"
                                                    name="payment_url"
                                                    placeholder="https://lien-de-paiement.com"
                                                    required
                                                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full"
                                                >

                                                <button type="submit"
                                                    class="bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-800">
                                                    Envoyer le lien
                                                </button>

                                            </form>                                     
                                        @elseif($request->status === 'payment_pending')

                                            <div class="flex flex-col gap-3">

                                                <a href="{{ $request->payment_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="text-blue-700 hover:underline text-sm">
                                                    Consulter le lien envoyé
                                                </a>

                                                <span class="text-xs text-gray-500">
                                                    Envoyé le {{ $request->payment_sent_at?->format('d/m/Y à H:i') }}
                                                </span>

                                                <form method="POST"
                                                    action="{{ route('admin.subscriptions.confirm-payment', $request->id) }}"
                                                    onsubmit="return confirm('Confirmer que le paiement a bien été reçu ?')">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-800">
                                                        Confirmer le paiement
                                                    </button>

                                                </form>

                                            </div>
                                        @endif

                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        Aucune demande Premium pour le moment.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Historique des invitations -->
            <div class="bg-white rounded-xl shadow mt-10 overflow-hidden">

                <div class="px-6 py-5 border-b">
                    <h3 class="text-lg font-bold text-gray-800">
                        Historique des invitations
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Suivez les invitations créées depuis l'administration.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">

                        <thead class="bg-gray-50 text-gray-500 text-sm">
                            <tr>
                                <th class="px-6 py-4">Adresse e-mail</th>
                                <th class="px-6 py-4">Créée le</th>
                                <th class="px-6 py-4">Expire le</th>
                                <th class="px-6 py-4">Statut</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($invitations as $invitation)
                                <tr>
                                    <td class="px-6 py-4 text-gray-800">
                                        {{ $invitation->email }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $invitation->created_at->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $invitation->expires_at->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($invitation->isUsed())
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Utilisée
                                            </span>
                                        @elseif($invitation->isExpired())
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Expirée
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-700">
                                                En attente
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        Aucune invitation créée pour le moment.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

            </div>

            <!-- Gestion des invitations -->
            <div class="bg-white rounded-xl shadow mt-10 p-6">

                <h3 class="text-lg font-bold text-gray-800 mb-2">
                    Inviter un nouveau testeur
                </h3>

                <p class="text-sm text-gray-500 mb-5">
                    Créez une invitation pour donner accès à MailShield.
                </p>

                <form method="POST" action="{{ route('admin.invitations.store') }}"
                    class="flex flex-col sm:flex-row gap-3">

                    @csrf

                    <input
                        type="email"
                        name="email"
                        placeholder="Adresse e-mail du testeur"
                        required
                        class="flex-1 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >

                    <button type="submit"
                        class="bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-800">
                        Créer une invitation
                    </button>

                </form>

                @if(session('invitation_link'))
                    <div class="bg-green-50 border border-green-200 rounded-xl p-5 mt-5">

                        <p class="font-semibold text-green-800 mb-2">
                            Invitation créée pour {{ session('invitation_email') }}
                        </p>

                        <div class="flex flex-col sm:flex-row gap-3">

                            <input type="text" id="invitationLink" readonly value="{{ session('invitation_link') }}" 
                                    class="flex-1 border border-gray-300 rounded-lg px-3 py-2 bg-white text-sm">

                            <button
                                type="button" onclick="navigator.clipboard.writeText(document.getElementById('invitationLink').value)"
                                class="bg-green-700 text-white px-5 py-2 rounded-lg hover:bg-green-800">
                                Copier le lien
                            </button>

                        </div>

                        <p class="text-sm text-gray-500 mt-3">
                            Ce lien est valable pendant 7 jours et ne peut être utilisé qu'une seule fois.
                        </p>

                    </div>
                @endif


                @error('email')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror

            </div>

            <!-- Dernières analyses -->
            <div class="bg-white rounded-xl shadow mt-10 overflow-hidden">

                <div class="px-6 py-5 border-b">
                    <h3 class="text-lg font-bold text-gray-800">
                        Dernières analyses
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Les 05 dernières analyses effectuées par les Utilisateurs.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">

                        <thead class="bg-gray-50 text-gray-500 text-sm">
                            <tr>
                                <th class="px-6 py-4">Utilisateur</th>
                                <th class="px-6 py-4">Expéditeur</th>
                                <th class="px-6 py-4">Sujet</th>
                                <th class="px-6 py-4">Score</th>
                                <th class="px-6 py-4">Risque</th>
                                <th class="px-6 py-4">Date</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($recentAnalyses as $analysis)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-800">
                                        {{ $analysis->user?->name ?? 'Utilisateur inconnu' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $analysis->sender }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $analysis->subject ?: 'Sans sujet' }}
                                    </td>

                                    <td class="px-6 py-4 font-semibold">
                                        {{ $analysis->risk_score }}/100
                                    </td>

                                    <td class="px-6 py-4">
                                        @php
                                            $riskColors = [
                                                'low' => 'bg-green-100 text-green-700',
                                                'medium' => 'bg-yellow-100 text-yellow-700',
                                                'high' => 'bg-orange-100 text-orange-700',
                                                'critical' => 'bg-red-100 text-red-700',
                                            ];

                                            $riskLabels = [
                                                'low' => 'Faible',
                                                'medium' => 'Moyen',
                                                'high' => 'Élevé',
                                                'critical' => 'Critique',
                                            ];

                                            $level = $analysis->risk_level;
                                        @endphp

                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $riskColors[$level] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ $riskLabels[$level] ?? $level }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 text-sm">
                                        {{ $analysis->analyzed_at?->format('d/m/Y H:i') ?? $analysis->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        Aucune analyse enregistrée pour le moment.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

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
                    <table class="w-full text-left">

                        <thead class="bg-gray-50 text-gray-500 text-sm">
                            <tr>
                                <th class="px-6 py-4">Nom</th>
                                <th class="px-6 py-4">Adresse e-mail</th>
                                <th class="px-6 py-4">Inscription</th>
                                <th class="px-6 py-4">Statut</th>
                                <th class="px-6 py-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($users as $user)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-800">
                                        {{ $user->name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $user->email }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $user->created_at->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($user->is_active)
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Actif
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Désactivé
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <form method="POST"
                                            action="{{ route('admin.testers.toggle', $user->id) }}">

                                            @csrf
                                            @method('PATCH')

                                            @if($user->is_active)
                                                <button type="submit"
                                                    class="bg-red-100 text-red-700 px-3 py-2 rounded-lg text-sm font-semibold hover:bg-red-200">
                                                    Désactiver
                                                </button>
                                            @else
                                                <button type="submit"
                                                    class="bg-green-100 text-green-700 px-3 py-2 rounded-lg text-sm font-semibold hover:bg-green-200">
                                                    Activer
                                                </button>
                                            @endif

                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        Aucun testeur inscrit pour le moment.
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
    <!-- Animation du graphique -->
    <script>
        const dailyAnalyses = @json($dailyAnalyses);

        const labels = dailyAnalyses.map(item => {
            return new Date(item.date).toLocaleDateString('fr-FR', {
                day: '2-digit',
                month: 'short'
            });
        });

        const values = dailyAnalyses.map(item => item.total);

        const ctx = document.getElementById('dailyAnalysesChart');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Analyses effectuées',
                    data: values,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.12)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
