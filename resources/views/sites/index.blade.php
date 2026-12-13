
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MailShield — Protégez votre boîte mail</title>

    <meta name="description"
        content="MailShield vous aide à analyser vos emails et à repérer les signaux suspects directement depuis Gmail.">

    <link rel="icon" href="{{ asset('logo/logo.png') }}">
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --navy: #172554;
            --text: #1e293b;
            --muted: #64748b;
            --background: #f4f7fb;
            --white: #ffffff;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(1120px, 92%);
            margin: 0 auto;
        }

        /* NAVIGATION */

        .navbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-content {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 23px;
            font-weight: 800;
            color: var(--navy);
            white-space: nowrap;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            font-size: 21px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            font-size: 14px;
            font-weight: 600;
            color: #475569;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            border: 1px solid transparent;
            transition: 0.2s ease;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 5px 14px rgba(37, 99, 235, 0.18);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-outline {
            background: white;
            color: var(--navy);
            border-color: var(--border);
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .menu-toggle {
            display: none;
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 9px 12px;
            font-size: 22px;
            cursor: pointer;
            color: var(--navy);
        }

        /* HERO */

        .hero {
            padding: 90px 0 85px;
            background:
                radial-gradient(circle at 85% 20%, rgba(96, 165, 250, 0.18), transparent 30%),
                linear-gradient(135deg, #f8fbff 0%, #eff6ff 100%);
            overflow: hidden;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 65px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border-radius: 30px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .hero-label span {
            width: 8px;
            height: 8px;
            background: #2563eb;
            border-radius: 50%;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 60px);
            line-height: 1.12;
            letter-spacing: -2px;
            color: var(--navy);
            margin-bottom: 22px;
        }

        .hero h1 strong {
            color: var(--primary);
        }

        .hero-description {
            max-width: 540px;
            font-size: 17px;
            color: var(--muted);
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 28px;
        }

        .hero-note {
            font-size: 13px;
            color: #64748b;
        }

        /* HERO VISUAL */

        .hero-visual {
            position: relative;
            min-height: 390px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .shield-circle {
            width: 270px;
            height: 270px;
            border-radius: 50%;
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            display: grid;
            place-items: center;
            box-shadow: 0 25px 70px rgba(37, 99, 235, 0.15);
        }

        .shield {
            width: 155px;
            height: 175px;
            background: linear-gradient(145deg, #3b82f6, #1e40af);
            clip-path: polygon(50% 0%, 92% 16%, 88% 65%, 50% 100%, 12% 65%, 8% 16%);
            display: grid;
            place-items: center;
            color: white;
            font-size: 72px;
            filter: drop-shadow(0 12px 12px rgba(30, 64, 175, 0.25));
        }

        .floating-card {
            position: absolute;
            background: white;
            border: 1px solid #e5eaf2;
            border-radius: 15px;
            padding: 16px 18px;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
        }

        .floating-card.top {
            top: 35px;
            right: 0;
        }

        .floating-card.bottom {
            bottom: 35px;
            left: 0;
        }

        .floating-card strong {
            display: block;
            color: var(--navy);
            font-size: 14px;
            margin-bottom: 3px;
        }

        .floating-card small {
            color: var(--muted);
            font-size: 12px;
        }

        .card-status {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #15803d;
            font-size: 13px;
            font-weight: 700;
        }

        .status-dot {
            width: 9px;
            height: 9px;
            background: #22c55e;
            border-radius: 50%;
        }

        /* SECTION GENERALE */

        section {
            scroll-margin-top: 90px;
        }

        .section {
            padding: 85px 0;
        }

        .section-heading {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 48px;
        }

        .section-heading .eyebrow {
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .section-heading h2 {
            font-size: clamp(28px, 4vw, 40px);
            line-height: 1.2;
            color: var(--navy);
            margin-bottom: 16px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 16px;
        }

        /* FEATURES */

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 30px;
            transition: 0.2s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
            border-color: #bfdbfe;
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: #eff6ff;
            font-size: 25px;
            margin-bottom: 22px;
        }

        .feature-card h3 {
            color: var(--navy);
            font-size: 19px;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 14px;
        }

        /* HOW IT WORKS */

        .how-section {
            background: white;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .step-card {
            padding: 25px;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: #fbfdff;
        }

        .step-number {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: var(--primary);
            color: white;
            border-radius: 12px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .step-card h3 {
            color: var(--navy);
            font-size: 18px;
            margin-bottom: 10px;
        }

        .step-card p {
            color: var(--muted);
            font-size: 14px;
        }

        /* INSTALLATION */

        .installation-box {
            background: linear-gradient(135deg, #172554, #1e40af);
            color: white;
            border-radius: 24px;
            padding: 55px;
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 35px;
        }

        .installation-box h2 {
            font-size: clamp(27px, 4vw, 38px);
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .installation-box p {
            color: #dbeafe;
            max-width: 620px;
            font-size: 15px;
        }

        .installation-box .btn {
            background: white;
            color: #1d4ed8;
            white-space: nowrap;
        }

        .installation-box .btn:hover {
            background: #eff6ff;
        }

        /* FOOTER */

        .footer {
            background: white;
            border-top: 1px solid var(--border);
            padding: 30px 0;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .footer p {
            color: var(--muted);
            font-size: 13px;
        }

        .footer-links {
            display: flex;
            gap: 22px;
            color: #64748b;
            font-size: 13px;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .nav-links {
                gap: 16px;
            }

            .hero-content {
                gap: 30px;
            }

            .hero-visual {
                min-height: 330px;
            }

            .shield-circle {
                width: 220px;
                height: 220px;
            }

            .shield {
                width: 130px;
                height: 150px;
                font-size: 58px;
            }

            .features-grid,
            .steps-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .installation-box {
                padding: 40px;
            }
        }

        @media (max-width: 680px) {
            .nav-content {
                min-height: 68px;
                flex-wrap: wrap;
                padding: 13px 0;
            }

            .menu-toggle {
                display: block;
            }

            .nav-links,
            .nav-actions {
                display: none;
                width: 100%;
            }

            .navbar.menu-open .nav-links {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
                padding: 15px 0;
            }

            .navbar.menu-open .nav-actions {
                display: flex;
                padding-bottom: 10px;
            }

            .nav-actions .btn {
                flex: 1;
            }

            .hero {
                padding: 60px 0 45px;
            }

            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
                font-size: 15px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-visual {
                min-height: 300px;
                margin-top: 10px;
            }

            .shield-circle {
                width: 205px;
                height: 205px;
            }

            .floating-card.top {
                right: 0;
                top: 15px;
            }

            .floating-card.bottom {
                left: 0;
                bottom: 15px;
            }

            .section {
                padding: 60px 0;
            }

            .features-grid,
            .steps-grid {
                grid-template-columns: 1fr;
            }

            .feature-card {
                padding: 25px;
            }

            .installation-box {
                grid-template-columns: 1fr;
                padding: 30px 25px;
                text-align: center;
            }

            .installation-box .btn {
                width: 100%;
            }

            .footer-content {
                flex-direction: column;
                text-align: center;
            }

            .footer-links {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        @media (max-width: 380px) {
            .logo {
                font-size: 20px;
            }

            .hero h1 {
                letter-spacing: -1px;
            }

            .hero-buttons .btn {
                width: 100%;
            }

            .floating-card {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->
    <header class="navbar" id="navbar">
        <div class="container nav-content">

            <a href="{{ url('/') }}" class="logo">
                <span class=""><img src="{{ asset('logo/logo.png') }}" width="40" alt=""></span>
                MailShield
            </a>

            <nav class="nav-links">
                <a href="#fonctionnalites">Fonctionnalités</a>
                <a href="#fonctionnement">Comment ça marche</a>
                <a href="#installation">Installation</a>
            </nav>

            <div class="nav-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline">
                        Tableau de bord
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">
                        Connexion
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Créer un compte
                    </a>
                @endif
            </div>

            <button class="menu-toggle" id="menuToggle"
                aria-label="Ouvrir le menu" aria-expanded="false">
                ☰
            </button>

        </div>
                    Créer un compte
                </a>
            </div>

            <button class="menu-toggle" id="menuToggle"
                aria-label="Ouvrir le menu" aria-expanded="false">
                ☰
            </button>

        </div>
    </header>

    <!-- HERO -->
    <main>
        <section class="hero">
            <div class="container hero-content">

                <div class="hero-text">
                    <div class="hero-label">
                        <span></span>
                        Votre assistant de sécurité email
                    </div>

                    <h1>
                        Gardez le contrôle de vos
                        <strong>emails.</strong>
                    </h1>

                    <p class="hero-description">
                        MailShield vous aide à repérer les emails suspects
                        grâce à une analyse des signaux de risque directement
                        depuis votre boîte Gmail.
                    </p>

                    <div class="hero-buttons">
                        <a href="{{ route('installation.guide') }}" class="btn btn-primary">
                            Installer l’extension
                            <span>→</span>
                        </a>

                        <a href="#fonctionnement" class="btn btn-outline">
                            Découvrir MailShield
                        </a>
                    </div>

                    <p class="hero-note">
                        Une aide à l’analyse de vos emails, simple et accessible.
                    </p>
                </div>

                <div class="hero-visual">
                    <div class="shield-circle">
                        <div class="shield">✓</div>
                    </div>

                    <div class="floating-card top">
                        <div class="card-status">
                            <span class="status-dot"></span>
                            Analyse effectuée
                        </div>
                        <small>Signaux de risque examinés</small>
                    </div>

                    <div class="floating-card bottom">
                        <strong>MailShield</strong>
                        <small>Votre assistant email</small>
                    </div>
                </div>

            </div>
        </section>

        <!-- FEATURES -->
        <section class="section" id="fonctionnalites">
            <div class="container">

                <div class="section-heading">
                    <div class="eyebrow">Fonctionnalités</div>

                    <h2>Une meilleure visibilité sur vos emails</h2>

                    <p>
                        MailShield vous accompagne dans l’identification
                        des éléments qui peuvent rendre un email suspect.
                    </p>
                </div>

                <div class="features-grid">

                    <article class="feature-card">
                        <div class="feature-icon">🔍</div>

                        <h3>Analyse des emails</h3>

                        <p>
                            Examinez les informations d’un email et
                            obtenez une analyse de ses principaux signaux.
                        </p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon">⚠️</div>

                        <h3>Signaux suspects</h3>

                        <p>
                            Repérez certains éléments pouvant indiquer
                            un risque, comme des liens ou des informations
                            inhabituelles.
                        </p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon">📊</div>

                        <h3>Niveau de risque</h3>

                        <p>
                            Consultez un score et un niveau de risque
                            pour vous aider à mieux comprendre le résultat
                            de l’analyse.
                        </p>
                    </article>

                </div>
            </div>
        </section>

        <!-- HOW IT WORKS -->
        <section class="section how-section" id="fonctionnement">
            <div class="container">

                <div class="section-heading">
                    <div class="eyebrow">Comment ça marche</div>

                    <h2>MailShield en trois étapes</h2>

                    <p>
                        Commencez à utiliser l’extension en quelques étapes
                        simples.
                    </p>
                </div>

                <div class="steps-grid">

                    <article class="step-card">
                        <div class="step-number">1</div>

                        <h3>Installez l’extension</h3>

                        <p>
                            Ajoutez MailShield à votre navigateur Chrome
                            en suivant le guide d’installation.
                        </p>
                    </article>

                    <article class="step-card">
                        <div class="step-number">2</div>

                        <h3>Analysez un email</h3>

                        <p>
                            Ouvrez un email dans Gmail et utilisez
                            MailShield pour lancer son analyse.
                        </p>
                    </article>

                    <article class="step-card">
                        <div class="step-number">3</div>

                        <h3>Consultez le résultat</h3>

                        <p>
                            Examinez le score, le niveau de risque
                            et les signaux détectés.
                        </p>
                    </article>

                </div>
            </div>
        </section>

        <!-- INSTALLATION -->
        <section class="section" id="installation">
            <div class="container">

                <div class="installation-box">
                    <div>
                        <h2>Prêt à découvrir MailShield ?</h2>

                        <p>
                            Installez l’extension et commencez à analyser
                            vos emails. Vous pourrez créer un compte ensuite
                            pour accéder aux fonctionnalités liées à votre
                            espace personnel.
                        </p>
                    </div>

                    <a href="{{ route('register') }}" class="btn">
                        Commencer maintenant →
                    </a>
                </div>

            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container footer-content">

            <a href="{{ url('/') }}" class="logo">
                <span class="logo-icon">🛡</span>
                MailShield
            </a>

            <p>
                © {{ date('Y') }} MailShield. Tous droits réservés.
            </p>

            <div class="footer-links">
                <a href="#fonctionnalites">Fonctionnalités</a>
                <a href="#installation">Installation</a>
                <a href="{{ route('login') }}">Connexion</a>
            </div>

        </div>
    </footer>

    <script>
        const navbar = document.getElementById('navbar');
        const menuToggle = document.getElementById('menuToggle');

        menuToggle.addEventListener('click', function () {
            const isOpen = navbar.classList.toggle('menu-open');

            menuToggle.setAttribute('aria-expanded', isOpen);
            menuToggle.textContent = isOpen ? '✕' : '☰';
        });

        document.querySelectorAll('.nav-links a').forEach(function (link) {
            link.addEventListener('click', function () {
                navbar.classList.remove('menu-open');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.textContent = '☰';
            });
        });
    </script>

</body>
</html>
