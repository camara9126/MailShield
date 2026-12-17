
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Historique des paiements - MailShield</title>
    <link rel="icon" href="{{ asset('logo/logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

        .header-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 15px 35px;
            background: white;
            box-shadow: 0 4px 20px rgba(15, 23, 42, .07);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #172554;
            font-size: 20px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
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
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #2563eb;
            font-weight: 800;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 190px;
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(0,0,0,.12);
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
            text-decoration: none;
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

        .dashboard {
            max-width: 1450px;
            margin: auto;
            padding: 35px;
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

        .revenue-card {
            position: relative;
            overflow: hidden;
            padding: 27px;
            border-radius: 17px;
            color: white;
            background: linear-gradient(120deg, #172554, #1d4ed8);
            box-shadow: 0 12px 28px rgba(29, 78, 216, .16);
            margin-bottom: 25px;
        }

        .revenue-card::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            right: -55px;
            top: -85px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
        }

        .revenue-label {
            color: #dbeafe;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .revenue-amount {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .revenue-icon {
            position: absolute;
            right: 35px;
            bottom: 25px;
            font-size: 42px;
            color: rgba(255,255,255,.22);
        }

        .panel {
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(15,23,42,.035);
            margin-bottom: 24px;
            overflow: hidden;
        }

        .panel-body {
            padding: 24px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 20px;
            color: #172554;
            font-size: 16px;
            font-weight: 800;
        }

        .section-title i {
            color: #2563eb;
            font-size: 19px;
        }

        .filters {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 15px;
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

        .filter-actions {
            display: flex;
            gap: 8px;
        }

        .btn-filter,
        .btn-reset {
            height: 45px;
            padding: 0 16px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }

        .btn-filter {
            color: white;
            background: #2563eb;
        }

        .btn-filter:hover {
            background: #1d4ed8;
        }

        .btn-reset {
            color: #64748b;
            background: #f1f5f9;
        }

        .btn-reset:hover {
            background: #e2e8f0;
        }

        .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 22px 24px;
            border-bottom: 1px solid #edf1f5;
        }

        .table-header h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: #172554;
        }

        .table-count {
            padding: 6px 11px;
            border-radius: 20px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .payment-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        .payment-table thead {
            background: #f8fafc;
        }

        .payment-table th {
            padding: 15px 18px;
            color: #64748b;
            text-align: left;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        .payment-table td {
            padding: 17px 18px;
            border-top: 1px solid #edf1f5;
            color: #334155;
            font-size: 13px;
            white-space: nowrap;
        }

        .payment-table tbody tr:hover {
            background: #f8fbff;
        }

        .client-name {
            color: #172554;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .client-email {
            color: #94a3b8;
            font-size: 11px;
        }

        .payment-reference {
            font-family: monospace;
            color: #475569;
            font-size: 12px;
        }

        .payment-amount {
            color: #172554;
            font-weight: 800;
        }

        .payment-method {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 7px;
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
            font-weight: 800;
        }

        .status-confirmed {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 10px;
            border-radius: 20px;
            color: #15803d;
            background: #dcfce7;
            font-size: 11px;
            font-weight: 800;
        }

        .status-other {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            color: #64748b;
            background: #f1f5f9;
            font-size: 11px;
            font-weight: 700;
        }

        .empty-state {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-state i {
            display: block;
            margin-bottom: 15px;
            color: #cbd5e1;
            font-size: 45px;
        }

        .empty-state h4 {
            color: #334155;
            font-size: 16px;
            font-weight: 700;
        }

        .empty-state p {
            color: #94a3b8;
            font-size: 13px;
        }

        .pagination-wrapper {
            padding: 20px 24px;
            border-top: 1px solid #edf1f5;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
        }

        .alert-danger {
            color: #991b1b;
            background: #fee2e2;
        }

        @media(max-width: 950px) {
            .filters {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-actions {
                grid-column: span 2;
            }
        }

        @media(max-width: 600px) {
            .header-actions {
                padding: 13px 17px;
            }

            .dashboard {
                padding: 22px 15px;
            }

            .page-header h1 {
                font-size: 22px;
            }

            .revenue-card {
                padding: 22px;
            }

            .revenue-amount {
                font-size: 27px;
            }

            .filters {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                grid-column: auto;
            }

            .btn-filter,
            .btn-reset {
                flex: 1;
            }

            .panel-body {
                padding: 18px;
            }

            .revenue-icon {
                right: 20px;
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

<nav class="header-actions">

    <a href="{{ route('dashboard') }}" class="brand">
        <img src="{{ asset('logo/logo.png') }}" alt="MailShield">
        MailShield
    </a>

    <div class="user-menu">
        <button type="button" class="user-menu-button" id="userMenuButton">
            <span class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </span>
            <span>⌄</span>
        </button>

        <div class="dropdown-menu" id="userDropdown">
            <a href="{{ route('profile.edit') }}">Mon profil</a>
            <a href="{{ route('admin.utilisateurs') }}">Utilisateurs</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">
                    Déconnexion
                </button>
            </form>
        </div>
    </div>

</nav>

<main class="dashboard">

    <div class="page-header">
        <div>
            <h1>Historique des paiements</h1>
            <p>Suivez et gérez toutes les transactions Premium de MailShield.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Retour au tableau de bord
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- TOTAL ENCAISSÉ --}}
    <section class="revenue-card">
        <div class="revenue-label">
            <i class="bi bi-wallet2"></i>
            Total des paiements confirmés
        </div>

        <div class="revenue-amount">
            {{ number_format($totalRevenue, 0, ',', ' ') }} FCFA
        </div>

        <i class="bi bi-graph-up-arrow revenue-icon"></i>
    </section>

    {{-- RECHERCHE ET FILTRES --}}
    <section class="panel">
        <div class="panel-body">

            <h3 class="section-title">
                <i class="bi bi-funnel"></i>
                Rechercher et filtrer
            </h3>

            <form action="{{ route('admin.payments.history') }}" method="GET">

                <div class="filters">

                    <div class="field">
                        <label>Recherche</label>
                        <input
                            type="text"
                            name="search"
                            class="field-control"
                            value="{{ request('search') }}"
                            placeholder="Nom, email ou référence..."
                        >
                    </div>

                    <div class="field">
                        <label>Mois</label>
                        <select name="month" class="field-control">
                            <option value="">Tous les mois</option>

                            @foreach(range(1, 12) as $month)
                                <option value="{{ $month }}"
                                    @selected(request('month') == $month)>
                                    {{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Année</label>
                        <select name="year" class="field-control">
                            <option value="">Toutes les années</option>

                            @foreach($years as $year)
                                <option value="{{ $year }}"
                                    @selected(request('year') == $year)>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn-filter">
                            <i class="bi bi-search"></i>
                            Filtrer
                        </button>

                        <a href="{{ route('admin.payments.history') }}"
                           class="btn-reset">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Effacer
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </section>

    {{-- TABLEAU --}}
    <section class="panel">

        <div class="table-header">
            <h3>
                <i class="bi bi-receipt text-blue-600"></i>
                Liste des transactions
            </h3>

            <span class="table-count">
                {{ $payments->total() }} résultat(s)
            </span>
        </div>

        <div class="table-responsive">

            <table class="payment-table">

                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Référence</th>
                        <th>Abonnement</th>
                        <th>Montant</th>
                        <th>Méthode</th>
                        <th>Statut</th>
                        <th>Date de paiement</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($payments as $payment)

                        <tr>
                            <td>
                                <div class="client-name">
                                    {{ $payment->user->name ?? 'Utilisateur supprimé' }}
                                </div>

                                <div class="client-email">
                                    {{ $payment->user->email ?? '—' }}
                                </div>
                            </td>

                            <td>
                                <span class="payment-reference">
                                    {{ $payment->payment_reference }}
                                </span>
                            </td>

                            <td>
                                {{ ucfirst($payment->subscription->plan ?? '—') }}
                            </td>

                            <td>
                                <span class="payment-amount">
                                    {{ number_format($payment->amount, 0, ',', ' ') }} FCFA
                                </span>
                            </td>

                            <td>
                                <span class="payment-method">
                                    {{ strtoupper($payment->payment_method) }}
                                </span>
                            </td>

                            <td>
                                @if($payment->status === 'confirmed')
                                    <span class="status-confirmed">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Confirmé
                                    </span>
                                @else
                                    <span class="status-other">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $payment->confirmed_at
                                    ? $payment->confirmed_at->format('d/m/Y H:i')
                                    : '—' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-receipt"></i>
                                    <h4>Aucun paiement trouvé</h4>
                                    <p>Les transactions correspondant à votre recherche apparaîtront ici.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($payments->hasPages())
            <div class="pagination-wrapper">
                {{ $payments->links() }}
            </div>
        @endif

    </section>

</main>

<script>
    const userMenuButton = document.getElementById('userMenuButton');
    const userDropdown = document.getElementById('userDropdown');

    userMenuButton.addEventListener('click', function(event) {
        event.stopPropagation();
        userDropdown.classList.toggle('active');
    });

    document.addEventListener('click', function(event) {
        if (!userDropdown.contains(event.target) &&
            !userMenuButton.contains(event.target)) {
            userDropdown.classList.remove('active');
        }
    });
</script>

</body>
</html>
