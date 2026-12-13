
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide d'installation — MailShield</title>

    <link rel="icon" href="{{ asset('logo/logo.png') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
            line-height: 1.7;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
            color: #1e40af;
        }

        .nav-link {
            color: #475569;
            font-weight: 600;
        }

        .hero {
            background: linear-gradient(135deg, #172554, #1e40af);
            color: white;
            text-align: center;
            padding: 65px 20px;
        }

        .hero h1 {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #dbeafe;
            max-width: 650px;
            margin: auto;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .intro {
            text-align: center;
            margin-bottom: 35px;
        }

        .intro h2 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .step {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 20px;
            display: flex;
            gap: 13px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            box-shadow: 0 5px 18px rgba(15, 23, 42, 0.04);
        }

        .number {
            min-width: 42px;
            height: 42px;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
        }

        .step h3 {
            margin-bottom: 7px;
            font-size: 18px;
        }

        .step p {
            color: #64748b;
        }

        .step code {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 14px;
        }

        .download-box {
            background: white;
            border: 1px solid #bfdbfe;
            border-radius: 16px;
            padding: 35px 20px;
            text-align: center;
            margin: 35px 0;
        }

        .download-box h2 {
            margin-bottom: 10px;
        }

        .download-box p {
            color: #64748b;
            margin-bottom: 22px;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 13px 25px;
            border-radius: 9px;
            font-weight: 700;
            transition: 0.2s;
        }

        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .note {
            background: #eff6ff;
            border-left: 4px solid #2563eb;
            padding: 18px;
            border-radius: 8px;
            margin-top: 25px;
            color: #1e40af;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            margin-top: 50px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 15px 5%;
            }

            .hero {
                padding: 45px 20px;
            }

            .hero h1 {
                font-size: 29px;
            }

            .step {
                padding: 20px 15px;
                gap: 13px;
                grid-template-columns: 1fr;
                display: block;
            }

            .step code {
                display: inline-block;
                margin-top: 8px;
                word-break: break-all;
            }

            .intro h2 {
                font-size: 23px;
            }

            .container {
                margin-top: 35px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="{{ url('/') }}" class="logo">
            <span class=""><img src="{{ asset('logo/logo.png') }}" width="40" alt=""></span>
            MailShield
        </a>
        <a href="{{ url('/') }}" class="nav-link">Retour à l'accueil</a>
    </nav>

    <section class="hero">
        <h1>Guide d'installation</h1>
        <p>
            Installez MailShield sur Google Chrome en quelques étapes
            et commencez à mieux protéger votre boîte Gmail.
        </p>
    </section>

    <main class="container">

        <div class="intro">
            <h2>Comment installer MailShield ?</h2>
            <p>Suivez les étapes ci-dessous pour installer l'extension.</p>
        </div>

        <div class="download-box">
            <h2>Téléchargez MailShield</h2>
            <p>
                Commencez par télécharger le fichier ZIP de l'extension
                sur votre ordinateur.
            </p>

            <a href="{{ asset('downloads/mailshield.zip') }}"
               class="btn"
               download="mailshield.zip">
                Télécharger MailShield
            </a>
        </div>

        <div class="cards">
            <div class="step">
                <div class="number">1</div>
                <div>
                    <h3>Extrayez le fichier ZIP</h3>
                    <p>
                        Ouvrez le dossier contenant le fichier
                        <strong>mailshield.zip</strong>.
                        Faites un clic droit dessus, puis sélectionnez
                        « Extraire tout » ou utilisez votre logiciel
                        de décompression habituel.
                    </p>
                </div>
            </div>

            <div class="step">
                <div class="number">2</div>
                <div>
                    <h3>Ouvrez les extensions Chrome</h3>
                    <p>
                        Lancez Google Chrome et saisissez cette adresse
                        dans la barre de navigation :
                        <br><br>
                        <code>chrome://extensions</code>
                    </p>
                </div>
            </div>

            <div class="step">
                <div class="number">3</div>
                <div>
                    <h3>Activez le mode développeur</h3>
                    <p>
                        Dans la page des extensions, activez le bouton
                        <strong>Mode développeur</strong>, généralement
                        situé en haut à droite.
                    </p>
                </div>
            </div>

            <div class="step">
                <div class="number">4</div>
                <div>
                    <h3>Chargez l'extension</h3>
                    <p>
                        Cliquez sur le bouton
                        <strong>Charger l'extension non empaquetée</strong>.
                        Une fenêtre de sélection de dossier va s'ouvrir.
                    </p>
                </div>
            </div>

            <div class="step">
                <div class="number">5</div>
                <div>
                    <h3>Sélectionnez le dossier MailShield</h3>
                    <p>
                        Sélectionnez le dossier que vous avez extrait.
                        Vérifiez qu'il contient directement le fichier
                        <strong>manifest.json</strong>, puis validez.
                    </p>
                </div>
            </div>

            <div class="step">
                <div class="number">6</div>
                <div>
                    <h3>Utilisez MailShield sur Gmail</h3>
                    <p>
                        L'extension devrait maintenant apparaître dans
                        la liste de vos extensions Chrome.
                        Ouvrez Gmail pour commencer à utiliser MailShield.
                        Vous pouvez également épingler son icône dans
                        la barre d'outils de Chrome.
                    </p>
                </div>
            </div>
        </div>

        <div class="note">
            <strong>Important :</strong>
            Ne sélectionnez pas le fichier ZIP lui-même.
            Vous devez sélectionner le dossier extrait qui contient
            directement le fichier manifest.json.
        </div>

    </main>

    <footer class="footer">
        © {{ date('Y') }} MailShield — Tous droits réservés.
    </footer>

</body>
</html>
