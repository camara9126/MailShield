
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Découvrez comment installer MailShield depuis le Chrome Web Store et connecter votre compte pour protéger votre boîte Gmail.">
    <meta name="theme-color" content="#0f1f3d">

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

        a { text-decoration: none; }

        .navbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 23px;
            font-weight: 800;
            color: #1e293b;
        }

        .logo img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }

        .logo span { color: #2563eb; }

        .nav-link {
            color: #475569;
            font-weight: 600;
        }

        .nav-link:hover { color: #2563eb; }

        .hero {
            background: linear-gradient(135deg, #0f1f3d, #1e40af);
            color: white;
            text-align: center;
            padding: 70px 20px;
        }

        .eyebrow {
            display: inline-block;
            padding: 6px 14px;
            margin-bottom: 17px;
            border: 1px solid #93c5fd66;
            border-radius: 30px;
            color: #bfdbfe;
            font-size: 13px;
            font-weight: 700;
        }

        .hero h1 {
            font-size: clamp(30px, 5vw, 43px);
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .hero p {
            color: #dbeafe;
            max-width: 700px;
            margin: auto;
        }

        .container {
            max-width: 1050px;
            margin: 48px auto;
            padding: 0 20px;
        }

        .intro {
            text-align: center;
            margin-bottom: 30px;
        }

        .intro h2 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .intro p { color: #64748b; }

        .availability {
            background: #fff;
            border: 1px solid #bfdbfe;
            border-radius: 18px;
            padding: 35px 25px;
            text-align: center;
            margin-bottom: 45px;
            box-shadow: 0 8px 25px #0f172a0a;
        }

        .availability-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: #eff6ff;
            font-size: 30px;
        }

        .availability h2 {
            margin-bottom: 8px;
            font-size: 24px;
        }

        .availability p {
            color: #64748b;
            max-width: 650px;
            margin: 0 auto 20px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 13px;
            border-radius: 30px;
            background: #dcfce7;
            color: #166534;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #16a34a;
        }

        .install-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #2563eb;
            color: white;
            padding: 14px 25px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 16px;
            transition: .2s;
        }

        .install-button:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .store-note {
            display: block;
            margin-top: 13px;
            color: #94a3b8;
            font-size: 13px;
        }

        .steps {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .step {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px;
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            align-items: center;
            gap: 28px;
            box-shadow: 0 5px 18px #0f172a0a;
        }

        .step:nth-child(even) .step-image {
            order: -1;
        }

        .step-content {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .number {
            flex: 0 0 43px;
            height: 43px;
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
            margin-bottom: 8px;
            font-size: 19px;
        }

        .step p {
            color: #64748b;
            font-size: 15px;
        }

        .step-image {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px;
            text-align: center;
        }

        .step-image img {
            display: block;
            width: 100%;
            max-height: 310px;
            object-fit: contain;
            border-radius: 7px;
        }

        .image-caption {
            display: block;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 8px;
        }

        .note {
            background: #eff6ff;
            border-left: 4px solid #2563eb;
            padding: 19px;
            border-radius: 8px;
            margin-top: 28px;
            color: #1e40af;
        }

        .requirements {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 25px;
            margin-top: 22px;
        }

        .requirements h2 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .requirements ul {
            padding-left: 20px;
            color: #64748b;
        }

        .help {
            text-align: center;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 25px;
            margin-top: 22px;
        }

        .help h2 {
            font-size: 20px;
            margin-bottom: 7px;
        }

        .help p { color: #64748b; }

        .help a {
            color: #2563eb;
            font-weight: 700;
        }

        .footer {
            text-align: center;
            padding: 25px 20px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            margin-top: 50px;
        }

        @media(max-width: 750px) {
            .navbar { padding: 14px 5%; }
            .logo { font-size: 20px; }
            .logo img { width: 34px; height: 34px; }

            .hero { padding: 50px 20px; }

            .container { margin-top: 35px; }

            .step {
                grid-template-columns: 1fr;
                padding: 20px;
                gap: 18px;
            }

            .step:nth-child(even) .step-image {
                order: 0;
            }

            .step h3 { font-size: 17px; }

            .step-image img { max-height: 280px; }

            .availability { padding: 27px 18px; }

            .intro h2 { font-size: 23px; }

            .install-button { width: 100%; }
        }

        @media(max-width: 380px) {
            .nav-link { font-size: 13px; }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="{{ url('/') }}" class="logo">
            <img src="{{ asset('logo/logo.png') }}" alt="Logo MailShield">
            <span>MailShield</span>
        </a>

        <a href="{{ url('/') }}" class="nav-link">
            Retour à l'accueil
        </a>
    </nav>

    <section class="hero">
        <div class="eyebrow">Disponible sur le Chrome Web Store</div>

        <h1>Installez MailShield sur Chrome</h1>

        <p>
            Protégez votre boîte Gmail en quelques clics.
            Installez l'extension officielle MailShield et bénéficiez
            d'une assistance pour repérer les emails et liens suspects.
        </p>
    </section>

    <main class="container">

        <div class="intro">
            <h2>Comment installer MailShield ?</h2>
            <p>Suivez ces étapes pour commencer à utiliser MailShield.</p>
        </div>

        <section class="availability">
            <div class="availability-icon">🛡️</div>

            <h2>MailShield est disponible !</h2>

            <p>
                L'extension MailShield a été validée par Google
                et est maintenant disponible sur le Chrome Web Store.
                Installez-la directement depuis la boutique officielle.
            </p>

            <span class="status">
                <span class="status-dot"></span>
                Extension publiée et validée
            </span>

            <br>

            <a
                href="https://chromewebstore.google.com/detail/immiehmjngnnbipnjikaloffacajaepc"
                target="_blank"
                rel="noopener noreferrer"
                class="install-button"
            >
                ⬇ Ajouter MailShield à Chrome
            </a>

            <span class="store-note">
                Installation officielle depuis Google Chrome Web Store.
            </span>
        </section>

        <div class="steps">

            <!-- ÉTAPE 1 -->
            <article class="step">
                <div class="step-content">
                    <div class="number">1</div>
                    <div>
                        <h3>Ouvrez Google Chrome</h3>
                        <p>
                            Sur votre ordinateur, lancez Google Chrome
                            et vérifiez que votre navigateur est à jour.
                            MailShield est conçu pour fonctionner sur Chrome
                            pour ordinateur.
                        </p>
                    </div>
                </div>
            </article>

            <!-- ÉTAPE 2 -->
            <article class="step">
                <div class="step-content">
                    <div class="number">2</div>
                    <div>
                        <h3>Accédez à la boutique officielle</h3>
                        <p>
                            Cliquez sur le bouton « Ajouter MailShield à Chrome »
                            pour ouvrir la fiche officielle de l'extension.
                            Vérifiez le nom et le logo de MailShield.
                        </p>
                    </div>
                </div>

                <div class="step-image">
                    <img
                        src="{{ asset('images/guide/chrome-web-store.png') }}"
                        alt="Fiche officielle de MailShield sur le Chrome Web Store"
                        loading="lazy"
                    >
                    <span class="image-caption">
                        Fiche officielle de MailShield
                    </span>
                </div>
            </article>

            <!-- ÉTAPE 3 -->
            <article class="step">
                <div class="step-content">
                    <div class="number">3</div>
                    <div>
                        <h3>Installez l'extension</h3>
                        <p>
                            Sur la fiche MailShield, cliquez sur
                            « Ajouter à Google Chrome », puis confirmez
                            l'installation dans la fenêtre qui apparaît.
                            Chrome installera automatiquement l'extension.
                        </p>
                    </div>
                </div>
            </article>

            <!-- ÉTAPE 4 -->
            <article class="step">
                <div class="step-content">
                    <div class="number">4</div>
                    <div>
                        <h3>Épinglez MailShield à Chrome</h3>
                        <p>
                            Cliquez sur l'icône Extensions (pièce de puzzle)
                            dans la barre d'outils de Chrome.
                            Repérez MailShield et cliquez sur l'épingle
                            pour afficher son icône directement dans la barre d'outils.
                        </p>
                    </div>
                </div>

                <div class="step-image">
                    <img
                        src="{{ asset('images/guide/epingler-mailshield.png') }}"
                        alt="Menu Extensions de Chrome avec MailShield épinglé"
                        loading="lazy"
                    >
                    <span class="image-caption">
                        MailShield dans la barre des extensions
                    </span>
                </div>
            </article>

            <!-- ÉTAPE 5 -->
            <article class="step">
                <div class="step-content">
                    <div class="number">5</div>
                    <div>
                        <h3>Connectez votre compte MailShield</h3>
                        <p>
                            Cliquez sur l'icône MailShield dans la barre d'outils.
                            Suivez les instructions pour connecter votre compte.
                            Une fois connecté, le popup affichera l'état
                            « Connecté ».
                        </p>
                    </div>
                </div>

                <div class="step-image">
                    <img
                        src="{{ asset('images/guide/connexion-mailshield.png') }}"
                        alt="Fenêtre de l'extension MailShield affichant un compte connecté"
                        loading="lazy"
                    >
                    <span class="image-caption">
                        Exemple de compte MailShield connecté
                    </span>
                </div>
            </article>

            <!-- ÉTAPE 6 -->
            <article class="step">
                <div class="step-content">
                    <div class="number">6</div>
                    <div>
                        <h3>Ouvrez votre boîte Gmail</h3>
                        <p>
                            Accédez à Gmail sur votre ordinateur.
                            Une fois l'extension installée et votre compte connecté,
                            MailShield pourra analyser les emails pris en charge
                            et signaler les éléments suspects.
                        </p>
                    </div>
                </div>
            </article>

        </div>

        <div class="note">
            <strong>À savoir :</strong>
            MailShield est conçu pour Google Chrome sur ordinateur
            et fonctionne avec Gmail. Il aide à identifier les emails
            et liens suspects, mais ne garantit pas une protection absolue
            contre toutes les menaces.
        </div>

        <section class="requirements">
            <h2>Avant de commencer</h2>

            <ul>
                <li>Un ordinateur équipé de Google Chrome.</li>
                <li>Un compte Gmail.</li>
                <li>Un compte MailShield pour connecter l'extension.</li>
                <li>Une connexion Internet.</li>
            </ul>
        </section>

        <section class="help">
            <h2>Besoin d'aide ?</h2>

            <p>
                Si vous rencontrez un problème lors de l'installation
                ou de la connexion, contactez notre équipe :
                <a href="mailto:contact@mailshieldapp.com">
                    contact@mailshieldapp.com
                </a>
            </p>
        </section>

    </main>

    <footer class="footer">
        © {{ date('Y') }} MailShield — Tous droits réservés.
    </footer>

</body>
</html>
