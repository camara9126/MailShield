
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MailShield — Mon profil</title>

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
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px 40px;
        }

        .page-heading {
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
            line-height: 1.6;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 22px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            border: 1px solid #e8edf5;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
            min-width: 0;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .card-description {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        /* Styles des formulaires Breeze */

        .card form {
            width: 100%;
        }

        .card label {
            display: block;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .card input:not([type="checkbox"]),
        .card input:not([type="submit"]) {
            max-width: 100%;
        }

        .card input[type="text"],
        .card input[type="email"],
        .card input[type="password"] {
            width: 100%;
            min-height: 43px;
            border: 1px solid #dbe3ef;
            border-radius: 9px;
            padding: 10px 12px;
            color: #334155;
            font-size: 14px;
            background: white;
            outline: none;
            margin-bottom: 15px;
        }

        .card input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }

        .card button,
        .card input[type="submit"] {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 9px;
            padding: 11px 18px;
            background: #2563eb;
            color: white;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .card button:hover,
        .card input[type="submit"]:hover {
            background: #1d4ed8;
        }

        .card button:focus {
            outline: 3px solid rgba(59, 130, 246, 0.2);
        }

        .card button.bg-red-600,
        .card button[class*="bg-red"] {
            background: #dc2626;
        }

        .card button.bg-red-600:hover,
        .card button[class*="bg-red"]:hover {
            background: #b91c1c;
        }

        .card p.text-sm {
            line-height: 1.6;
        }

        .card .text-gray-600 {
            color: #64748b;
        }

        .card .text-gray-900 {
            color: #334155;
        }

        .card .text-red-600 {
            color: #dc2626;
        }

        .card .text-green-600 {
            color: #16a34a;
        }

        .card .text-green-500 {
            color: #16a34a;
        }

        .card .text-sm {
            font-size: 13px;
        }

        .card .mt-2 {
            margin-top: 8px;
        }

        .card .mt-4 {
            margin-top: 16px;
        }

        .card .mt-6 {
            margin-top: 24px;
        }

        .card .flex {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .card .gap-4 {
            gap: 16px;
        }

        .card .space-y-6 > * + * {
            margin-top: 24px;
        }

        .card .block {
            display: block;
        }

        .card .inline-flex {
            display: inline-flex;
        }

        .card .max-w-xl {
            max-width: 100%;
        }

        .card .rounded-md {
            border-radius: 9px;
        }

        .card .shadow-sm {
            box-shadow: none;
        }

        .card .border-gray-300 {
            border-color: #dbe3ef;
        }

        .card .focus\:ring-indigo-500:focus {
            border-color: #3b82f6;
        }

        .card .underline {
            text-decoration: underline;
        }

        .danger-card {
            border-color: #fecaca;
        }

        .danger-card .card-title {
            color: #b91c1c;
        }

        .danger-card .card-description {
            color: #7f1d1d;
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
                gap: 14px;
            }

            .container {
                margin-top: 25px;
                padding: 0 14px 30px;
            }

            .page-heading h1 {
                font-size: 22px;
            }

            .card {
                padding: 19px;
                border-radius: 12px;
            }

            .card button {
                max-width: 100%;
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

            <div class="page-heading">
                <h1>Mon profil</h1>
                <p>
                    Gérez vos informations personnelles et les paramètres de sécurité de votre compte MailShield.
                </p>
            </div>

            <div class="profile-grid">

                {{-- INFORMATIONS DU PROFIL --}}
                <section class="card">

                    <h2 class="card-title">Informations personnelles</h2>

                    <p class="card-description">
                        Modifiez votre nom et votre adresse email associés à votre compte.
                    </p>

                    <div>
                        @include('profile.partials.update-profile-information-form')
                    </div>

                </section>

                {{-- MOT DE PASSE --}}
                <section class="card">

                    <h2 class="card-title">Sécurité du compte</h2>

                    <p class="card-description">
                        Modifiez votre mot de passe pour protéger votre compte MailShield.
                    </p>

                    <div>
                        @include('profile.partials.update-password-form')
                    </div>

                </section>

                {{-- SUPPRESSION DU COMPTE --}}
                <section class="card danger-card">

                    <h2 class="card-title">Zone de danger</h2>

                    <p class="card-description">
                        La suppression de votre compte est une action définitive.
                        Assurez-vous de vouloir continuer avant de confirmer.
                    </p>

                    <div>
                        @include('profile.partials.delete-user-form')
                    </div>

                </section>

            </div>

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
