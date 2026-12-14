<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Guide d'installation de MailShield depuis le Chrome Web Store.">
    <title>Guide d'installation — MailShield</title>
    <link rel="icon" href="{{ asset('logo/logo.png') }}">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:Arial,sans-serif;background:#f4f7fb;color:#1e293b;line-height:1.7}
        a{text-decoration:none}
        .navbar{background:#fff;border-bottom:1px solid #e2e8f0;padding:16px 7%;display:flex;justify-content:space-between;align-items:center;gap:20px}
        .logo{display:flex;align-items:center;gap:9px;font-size:23px;font-weight:800;color:#1e293b}
        .logo img{width:38px;height:38px;object-fit:contain}
        .logo span{color:#2563eb}
        .nav-link{color:#475569;font-weight:600}
        .nav-link:hover{color:#2563eb}
        .hero{background:linear-gradient(135deg,#0f1f3d,#1e40af);color:white;text-align:center;padding:65px 20px}
        .eyebrow{display:inline-block;padding:6px 13px;margin-bottom:16px;border:1px solid #93c5fd66;border-radius:30px;color:#bfdbfe;font-size:13px;font-weight:700}
        .hero h1{font-size:clamp(30px,5vw,42px);line-height:1.2;margin-bottom:14px}
        .hero p{color:#dbeafe;max-width:680px;margin:auto}
        .container{max-width:920px;margin:48px auto;padding:0 20px}
        .intro{text-align:center;margin-bottom:30px}
        .intro h2{font-size:27px;margin-bottom:8px}
        .intro p{color:#64748b}
        .availability{background:#fff;border:1px solid #bfdbfe;border-radius:16px;padding:30px;text-align:center;margin-bottom:35px;box-shadow:0 5px 18px #0f172a0a}
        .availability-icon{width:54px;height:54px;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;border-radius:16px;background:#eff6ff;color:#2563eb;font-size:25px}
        .availability h2{margin-bottom:8px;font-size:22px}
        .availability p{color:#64748b;max-width:620px;margin:0 auto 18px}
        .status{display:inline-flex;align-items:center;gap:8px;padding:7px 12px;border-radius:30px;background:#fff7ed;color:#9a3412;font-size:13px;font-weight:700}
        .status-dot{width:8px;height:8px;border-radius:50%;background:#f97316}
        .steps{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
        .step{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:24px;display:flex;align-items:flex-start;gap:14px;box-shadow:0 5px 18px #0f172a0a}
        .number{flex:0 0 42px;height:42px;background:#dbeafe;color:#1d4ed8;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:18px}
        .step h3{margin-bottom:7px;font-size:17px}
        .step p{color:#64748b;font-size:15px}
        .note{background:#eff6ff;border-left:4px solid #2563eb;padding:18px;border-radius:8px;margin-top:28px;color:#1e40af}
        .requirements{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:24px;margin-top:22px}
        .requirements h2{font-size:19px;margin-bottom:10px}
        .requirements ul{padding-left:20px;color:#64748b}
        .footer{text-align:center;padding:25px 20px;color:#94a3b8;border-top:1px solid #e2e8f0;margin-top:50px}
        @media(max-width:650px){.navbar{padding:14px 5%}.logo{font-size:20px}.logo img{width:34px;height:34px}.hero{padding:48px 20px}.steps{grid-template-columns:1fr}.container{margin-top:35px}.availability{padding:25px 18px}.step{padding:20px 17px}.intro h2{font-size:23px}}
        @media(max-width:380px){.nav-link{font-size:13px}}
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ url('/') }}" class="logo">
            <img src="{{ asset('logo/logo.png') }}" alt="Logo MailShield">
            <span>MailShield</span>
        </a>
        <a href="{{ url('/') }}" class="nav-link">Retour à l'accueil</a>
    </nav>

    <section class="hero">
        <div class="eyebrow">Installation simple et rapide</div>
        <h1>Installez MailShield sur Chrome</h1>
        <p>Retrouvez bientôt MailShield directement sur le Chrome Web Store. L'installation se fera en quelques clics, sans téléchargement de fichier ZIP ni activation du mode développeur.</p>
    </section>

    <main class="container">
        <div class="intro">
            <h2>Comment installer MailShield ?</h2>
            <p>Après sa publication sur le Chrome Web Store, suivez ces quelques étapes.</p>
        </div>

        <section class="availability" aria-labelledby="availability-title">
            <div class="availability-icon" aria-hidden="true">🛡️</div>
            <h2 id="availability-title">MailShield arrive sur le Chrome Web Store</h2>
            <p>Nous préparons actuellement la publication officielle de l'extension. Le lien d'installation sera ajouté ici dès que la fiche MailShield sera disponible et validée par Google.</p>
            <span class="status"><span class="status-dot"></span>Publication en préparation</span>
        </section>

        <div class="steps">
            <article class="step"><div class="number">1</div><div><h3>Ouvrez Google Chrome</h3><p>Sur votre ordinateur, lancez le navigateur Google Chrome et vérifiez qu'il est à jour.</p></div></article>
            <article class="step"><div class="number">2</div><div><h3>Accédez à la fiche MailShield</h3><p>Ouvrez la fiche officielle MailShield sur le Chrome Web Store depuis le lien qui sera disponible sur cette page après publication.</p></div></article>
            <article class="step"><div class="number">3</div><div><h3>Cliquez sur « Ajouter à Chrome »</h3><p>Sur la fiche de l'extension, cliquez sur <strong>Ajouter à Chrome</strong>, puis confirmez votre choix dans la fenêtre de Chrome.</p></div></article>
            <article class="step"><div class="number">4</div><div><h3>Épinglez MailShield à la barre d'outils</h3><p>Ouvrez le menu des extensions de Chrome, puis épinglez MailShield pour retrouver facilement son icône.</p></div></article>
            <article class="step"><div class="number">5</div><div><h3>Connectez votre compte MailShield</h3><p>Cliquez sur l'icône MailShield et suivez les instructions affichées pour connecter votre compte à l'application.</p></div></article>
            <article class="step"><div class="number">6</div><div><h3>Ouvrez Gmail sur votre ordinateur</h3><p>Accédez à votre boîte Gmail. Une fois l'extension installée et votre compte connecté, MailShield pourra analyser les emails pris en charge et signaler les éléments suspects.</p></div></article>
        </div>

        <div class="note"><strong>À savoir :</strong> MailShield est conçu pour Google Chrome sur ordinateur et fonctionne avec Gmail. Il aide à repérer les emails et liens suspects, mais ne garantit pas une protection absolue contre toutes les menaces.</div>

        <section class="requirements">
            <h2>Avant de commencer</h2>
            <ul>
                <li>Un ordinateur équipé de Google Chrome.</li>
                <li>Un compte Gmail.</li>
                <li>Un compte MailShield pour connecter l'extension.</li>
                <li>Une connexion Internet pour l'installation et la connexion au compte.</li>
            </ul>
        </section>
    </main>

    <footer class="footer">© {{ date('Y') }} MailShield — Tous droits réservés.</footer>
</body>
</html>
