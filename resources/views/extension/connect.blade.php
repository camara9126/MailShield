
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Connecter MailShield</title>

    <link rel="icon" href="{{ asset('logo/logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
        
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            text-align: center;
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
            /* margin-bottom: 20px; */
            padding: 20px;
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

        h2 {
            margin: 0 0 10px;
            font-size: 22px;
        }

        p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .button {
            width: 50%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .button:hover {
            background: #1d4ed8;
        }

        .footer {
            margin-top: 18px;
            font-size: 11px;
            color: #94a3b8;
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

        <main>
            <h1>Connecter MailShield</h1>

            @if ($extensionConnected)
                <p>
                    Votre extension MailShield est déjà connectée à votre compte.
                    Pour la déconnecter, vous pouvez le faire depuis l'extension elle-même.
                </p>
                <p>
                    <a href="{{ route('dashboard') }}" class="button">
                        Retour au tableau de bord
                    </a>
                </p>
            @else
                
                <p>
                    Pour connecter l'extension MailShield à votre compte, vous devez générer un code de connexion temporaire et le saisir dans l'extension.
                </p>   

                <button class="button" id="connectButton">
                    Connecter mon extension
                </button>

                <div id="codeContainer" class="flex flex-col">
                    <p>Votre code de connexion temporaire :</p>

                    <input type="text" id="authCode" readonly 
                        class="flex-1 border border-gray-300 rounded-lg px-3 py-2 bg-white text-sm"
                        style="width: 50%;">
                    <button
                        type="button" onclick="navigator.clipboard.writeText(document.getElementById('authCode').value)" title="Copier le code"
                        class=" btn text-white px-5 py-2 rounded-lg hover:bg-info" style="cursor: pointer; background: green; color: #ffff">
                        Copier le lien
                    </button>

                    <p id="countdown" style="color: #dc2626; font-weight: bold;">
                        Expiration dans : 02:00
                    </p>

                    <p>
                        Copiez ce code et saisissez-le dans l'extension MailShield.
                    </p>
                </div>

                <p id="message"></p>
            @endif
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

        const button = document.getElementById('connectButton');
        const codeContainer = document.getElementById('codeContainer');
        const authCode = document.getElementById('authCode');
        const message = document.getElementById('message');

        button.addEventListener('click', async () => {
            button.disabled = true;
            message.textContent = 'Génération du code...';

            try {
                const response = await fetch(
                    "{{ route('extension.generate-code') }}",
                    {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document
                                .querySelector('meta[name="csrf-token"]')
                                .content
                        }
                    }
                );

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(
                        data.message || 'Impossible de générer le code.'
                    );
                }

                authCode.value = data.code;
                codeContainer.style.display = 'block';

                button.disabled = true;
                button.textContent = 'Code généré';

                message.textContent = 'Votre code est valide pendant 2 minutes.';
                message.style.color = '#16a34a';
                let remainingSeconds = data.expires_in;

                const countdown = document.getElementById('countdown');

                const timer = setInterval(() => {
                    remainingSeconds--;

                    const minutes = Math.floor(remainingSeconds / 60);
                    const seconds = remainingSeconds % 60;

                    countdown.textContent =
                        `Expiration dans : ${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

                    if (remainingSeconds <= 0) {
                        clearInterval(timer);

                        countdown.textContent = 'Code expiré.';

                        authCode.value = '';
                        button.disabled = false;
                        button.textContent = 'Générer un nouveau code';

                        codeContainer.style.display = 'none';

                        message.textContent = 'Votre code a expiré. Vous pouvez en générer un nouveau.';
                        message.style.color = '#dc2626';
                    }
                }, 1000);
            } catch (error) {
                message.textContent = error.message;
            } finally {
                if (!authCode.value) {
                    button.disabled = false;
                }
            }
        });
    </script>
</body>
</html>
