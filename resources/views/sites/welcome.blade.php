<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07152d">
    <meta name="description" content="MailShield aide à détecter les emails suspects, les tentatives de phishing et les liens dangereux dans Gmail.">
    <title>MailShield — La sécurité de vos emails, en toute simplicité</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="icon" href="{{ asset('logo/logo.png') }}">
     
    <style>
        :root {
            --navy: #07152d;
            --navy-2: #0b2042;
            --blue: #2563eb;
            --blue-bright: #3b82f6;
            --cyan: #22d3ee;
            --ink: #10203a;
            --muted: #64748b;
            --line: #e5edf7;
            --surface: #f5f8fc;
            --white: #fff;
            --green: #16a36a;
            --red: #e34b5f;
            --shadow: 0 24px 70px rgba(8, 27, 59, .14);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            color: var(--ink);
            background: #fff;
            font-family: "DM Sans", sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        .container { width: min(1160px, calc(100% - 48px)); margin: 0 auto; }

        .site-header {
            position: sticky; top: 0; z-index: 20;
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226,232,240,.8);
        }
        .nav {
            min-height: 78px; display: flex; align-items: center;
            justify-content: space-between; gap: 28px;
        }
        .brand { display: inline-flex; align-items: center; gap: 11px; font-family: Manrope, sans-serif; font-weight: 800; font-size: 21px; letter-spacing: -.7px; }
        .brand-mark {
            width: 38px; height: 38px; display: grid; place-items: center;
            color: white; border-radius: 12px;
            background: linear-gradient(145deg, #3b82f6, #1746b8);
            box-shadow: 0 7px 18px rgba(37,99,235,.25);
        }
        .brand-mark svg { width: 22px; height: 22px; }
        .brand span span { color: var(--blue); }
        .nav-links { display: flex; align-items: center; gap: 30px; color: #52627a; font-size: 14px; font-weight: 600; }
        .nav-links a:hover { color: var(--blue); }
        .nav-actions { display: flex; align-items: center; gap: 12px; }
        .menu-toggle {
            display: none; width: 42px; height: 42px; padding: 0;
            align-items: center; justify-content: center; flex: 0 0 auto;
            border: 1px solid #dbe5f1; border-radius: 10px;
            color: #243653; background: #fff; cursor: pointer;
        }
        .menu-toggle svg { width: 21px; height: 21px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 9px;
            min-height: 46px; padding: 0 19px; border-radius: 10px;
            font-size: 14px; font-weight: 700; transition: .2s ease;
            border: 1px solid transparent; cursor: pointer;
        }
        .btn-primary { color: white; background: var(--blue); box-shadow: 0 8px 18px rgba(37,99,235,.2); }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }
        .btn-outline { color: #243653; border-color: #dbe5f1; background: white; }
        .btn-outline:hover { border-color: #9db9e9; color: var(--blue); }
        .btn-white { background: white; color: var(--navy); }
        .btn-white:hover { transform: translateY(-2px); box-shadow: 0 12px 25px rgba(0,0,0,.16); }

        .hero {
            position: relative; overflow: hidden; color: white;
            background:
                radial-gradient(ellipse at 78% 42%, rgba(37,99,235,.28), transparent 36%),
                radial-gradient(ellipse at 10% 0%, rgba(34,211,238,.12), transparent 32%),
                linear-gradient(125deg, #07152d 0%, #0a1d3b 58%, #0b2550 100%);
        }
        .hero::before {
            content: ""; position: absolute; inset: 0; pointer-events: none; opacity: .16;
            background-image: linear-gradient(rgba(148,184,238,.16) 1px, transparent 1px), linear-gradient(90deg, rgba(148,184,238,.16) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: linear-gradient(to right, transparent, black 55%, black);
        }
        .hero-grid { position: relative; z-index: 1; display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: 64px; padding: 88px 0 104px; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 9px; padding: 8px 12px;
            border: 1px solid rgba(125,177,255,.25); border-radius: 999px;
            background: rgba(37,99,235,.12); color: #b8d7ff;
            font-size: 12px; font-weight: 700; letter-spacing: .35px;
        }
        .eyebrow-dot { width: 7px; height: 7px; border-radius: 50%; background: #4ade80; box-shadow: 0 0 0 4px rgba(74,222,128,.12); }
        h1, h2, h3, p { margin-top: 0; }
        h1 { margin: 22px 0 20px; max-width: 650px; font: 800 clamp(39px, 5vw, 59px)/1.1 Manrope, sans-serif; letter-spacing: -2.4px; }
        h1 em { color: #65a7ff; font-style: normal; }
        .hero-copy { max-width: 540px; color: #b8c7dc; font-size: 17px; line-height: 1.8; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 13px; margin-top: 30px; }
        .hero-note { display: flex; align-items: center; gap: 9px; margin-top: 22px; color: #8fa4c2; font-size: 12px; }
        .hero-note svg { color: #55d6a2; flex: 0 0 auto; }

        .visual-wrap { position: relative; min-width: 0; }
        .glow { position: absolute; width: 360px; height: 360px; border-radius: 50%; background: #2563eb; filter: blur(100px); opacity: .22; top: 5%; left: 18%; }
        .security-window {
            position: relative; overflow: hidden; border: 1px solid rgba(168,198,245,.24);
            border-radius: 19px; background: #fff; color: var(--ink);
            box-shadow: 0 35px 90px rgba(0,0,0,.32); transform: perspective(1200px) rotateY(-5deg) rotateX(2deg);
        }
        .window-top { height: 48px; display: flex; align-items: center; gap: 7px; padding: 0 17px; background: #f7f9fc; border-bottom: 1px solid #e9eef5; }
        .window-dot { width: 8px; height: 8px; border-radius: 50%; background: #cbd5e1; }
        .window-title { margin-left: 8px; color: #7b8ba3; font-size: 11px; font-weight: 700; }
        .window-body { padding: 23px; }
        .scan-label { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; color: #718198; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; }
        .live { color: var(--green); display: inline-flex; align-items: center; gap: 6px; text-transform: none; letter-spacing: 0; }
        .live::before { content: ""; width: 6px; height: 6px; background: #20b77b; border-radius: 50%; }
        .mail-card { padding: 17px; border: 1px solid #e8edf4; border-radius: 12px; }
        .mail-head { display: flex; gap: 11px; align-items: center; }
        .avatar { width: 36px; height: 36px; display: grid; place-items: center; flex: 0 0 auto; border-radius: 50%; background: #eaf1ff; color: #2861ce; font-size: 13px; font-weight: 800; }
        .mail-from { font-size: 12px; font-weight: 800; }
        .mail-address { margin-top: 3px; color: #91a0b4; font-size: 10px; }
        .mail-subject { margin: 18px 0 8px; font: 800 15px Manrope, sans-serif; }
        .mail-text { color: #718198; font-size: 11px; line-height: 1.7; }
        .fake-link { display: inline-block; margin-top: 12px; padding: 8px 10px; border-radius: 7px; background: #fff1f2; color: #c33e50; font-size: 10px; font-weight: 700; }
        .risk-result { display: flex; align-items: center; gap: 12px; margin-top: 14px; padding: 13px; border-radius: 10px; background: #fff5f5; border: 1px solid #ffe1e4; }
        .risk-icon { width: 34px; height: 34px; display: grid; place-items: center; flex: 0 0 auto; border-radius: 10px; background: #ffe1e4; color: #d83d54; }
        .risk-title { color: #a72f43; font-size: 11px; font-weight: 800; }
        .risk-desc { margin-top: 3px; color: #9b6871; font-size: 10px; }
        .score { margin-left: auto; color: #c43b50; font: 800 20px Manrope, sans-serif; }
        .float-badge {
            position: absolute; right: -22px; bottom: 35px; display: flex; align-items: center; gap: 10px;
            padding: 13px 16px; border: 1px solid #e8eef7; border-radius: 12px;
            background: white; color: #18304f; box-shadow: var(--shadow); font-size: 11px; font-weight: 800;
        }
        .float-check { width: 28px; height: 28px; display: grid; place-items: center; border-radius: 9px; color: #078b5b; background: #e6fbf2; }

        .trust-strip { border-bottom: 1px solid var(--line); background: #fff; }
        .trust-inner { display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 38px; padding: 23px 0; color: #718198; font-size: 12px; font-weight: 700; }
        .trust-item { display: inline-flex; align-items: center; gap: 8px; }
        .trust-item svg { color: var(--blue); }

        .section { padding: 94px 0; }
        .section-soft { background: var(--surface); }
        .section-heading { max-width: 650px; margin: 0 auto 48px; text-align: center; }
        .kicker { margin-bottom: 13px; color: var(--blue); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.4px; }
        h2 { margin-bottom: 14px; color: var(--navy); font: 800 clamp(29px, 3.4vw, 40px)/1.2 Manrope, sans-serif; letter-spacing: -1.3px; }
        .section-heading p { margin-bottom: 0; color: var(--muted); font-size: 15px; line-height: 1.8; }
        .features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .feature-card { padding: 27px; border: 1px solid var(--line); border-radius: 15px; background: white; transition: .2s ease; }
        .feature-card:hover { transform: translateY(-4px); border-color: #c7d9f5; box-shadow: 0 18px 35px rgba(21,53,99,.07); }
        .feature-icon { width: 46px; height: 46px; display: grid; place-items: center; margin-bottom: 21px; border-radius: 13px; color: var(--blue); background: #edf4ff; }
        .feature-icon svg { width: 22px; height: 22px; }
        .feature-card h3 { margin-bottom: 9px; color: #142744; font: 800 16px Manrope, sans-serif; }
        .feature-card p { margin-bottom: 0; color: #718198; font-size: 13px; line-height: 1.75; }

        .how-grid { display: grid; grid-template-columns: .9fr 1.1fr; align-items: center; gap: 70px; }
        .how-copy p { color: var(--muted); font-size: 15px; line-height: 1.8; }
        .steps { display: grid; gap: 20px; margin-top: 28px; }
        .step { display: flex; gap: 15px; align-items: flex-start; }
        .step-number { width: 34px; height: 34px; flex: 0 0 auto; display: grid; place-items: center; border-radius: 10px; background: #eaf1ff; color: var(--blue); font: 800 13px Manrope, sans-serif; }
        .step h3 { margin: 2px 0 5px; color: #142744; font-size: 14px; font-weight: 800; }
        .step p { margin: 0; color: #7b8ba1; font-size: 12px; line-height: 1.7; }
        .dashboard-card { padding: 24px; border: 1px solid #e5edf7; border-radius: 17px; background: white; box-shadow: var(--shadow); }
        .dash-top { display: flex; justify-content: space-between; align-items: center; gap: 15px; padding-bottom: 18px; border-bottom: 1px solid #edf1f6; }
        .dash-title { color: #152b49; font: 800 15px Manrope, sans-serif; }
        .dash-status { padding: 6px 9px; border-radius: 999px; color: #078b5b; background: #e9fbf3; font-size: 10px; font-weight: 800; }
        .dash-stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; margin: 18px 0; }
        .stat { padding: 13px; border: 1px solid #edf1f6; border-radius: 10px; }
        .stat strong { display: block; color: #142744; font: 800 21px Manrope, sans-serif; }
        .stat span { display: block; margin-top: 4px; color: #8795a8; font-size: 10px; }
        .dash-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 13px 2px; border-top: 1px solid #f0f3f7; font-size: 11px; }
        .dash-row span:first-child { color: #4d6079; font-weight: 700; }
        .pill { padding: 5px 8px; border-radius: 999px; font-size: 9px; font-weight: 800; }
        .pill-safe { color: #078b5b; background: #e9fbf3; }
        .pill-risk { color: #bf4052; background: #fff0f2; }

        .cta { padding: 0 0 94px; background: var(--surface); }
        .cta-panel {
            position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; gap: 35px;
            padding: 48px 54px; border-radius: 20px; color: white;
            background: radial-gradient(circle at 85% 10%, rgba(59,130,246,.4), transparent 30%), linear-gradient(120deg, #08172f, #10336a);
        }
        .cta-panel::after { content: ""; position: absolute; width: 260px; height: 260px; right: 18%; bottom: -210px; border: 1px solid rgba(255,255,255,.15); border-radius: 50%; box-shadow: 0 0 0 28px rgba(255,255,255,.025), 0 0 0 58px rgba(255,255,255,.02); }
        .cta-panel h2 { position: relative; z-index: 1; max-width: 560px; margin-bottom: 10px; color: white; font-size: clamp(25px,3vw,34px); }
        .cta-panel p { position: relative; z-index: 1; margin: 0; color: #b9cbe5; font-size: 14px; line-height: 1.7; }
        .cta-panel .btn { position: relative; z-index: 1; flex: 0 0 auto; }

        footer { padding: 31px 0; background: #061329; color: #91a4c0; }
        .footer-inner { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 18px; }
        .footer-brand { color: white; font: 800 17px Manrope, sans-serif; }
        .footer-brand span { color: #60a5fa; }
        .footer-copy { font-size: 11px; }
        .footer-links { display: flex; gap: 22px; font-size: 11px; font-weight: 600; }
        .footer-links a:hover { color: white; }

        @media (max-width: 900px) {
            .nav { position: relative; }
            .menu-toggle { display: inline-flex; }
            .nav-links {
                display: none; position: absolute; top: calc(100% + 1px); left: 0; right: 0;
                z-index: 30; flex-direction: column; align-items: stretch; gap: 0;
                padding: 10px; border: 1px solid var(--line); border-radius: 0 0 14px 14px;
                background: #fff; box-shadow: 0 18px 35px rgba(15, 35, 65, .14);
            }
            .nav-links.is-open { display: flex; }
            .nav-links a { padding: 13px 12px; border-radius: 8px; }
            .nav-links a:hover { background: #f1f6ff; }
            .mobile-nav-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 9px; padding: 10px 8px 6px; border-top: 1px solid var(--line); }
            .mobile-nav-actions .btn { width: 100%; padding: 0 10px; font-size: 12px; }
            .hero-grid { grid-template-columns: 1fr; gap: 52px; padding: 70px 0 85px; }
            .hero-content { max-width: 700px; }
            .visual-wrap { width: min(590px, 100%); margin: 0 auto; }
            .how-grid { grid-template-columns: 1fr; gap: 38px; }
        }
        @media (max-width: 640px) {
            .container { width: min(100% - 32px, 1160px); }
            .nav { min-height: 68px; }
            .brand { font-size: 19px; }
            .brand-mark { width: 35px; height: 35px; }
            .nav-actions { display: none; }
            .menu-toggle { width: 40px; height: 40px; }
            .hero-grid { padding: 58px 0 72px; }
            h1 { font-size: 39px; letter-spacing: -1.8px; }
            .hero-copy { font-size: 15px; }
            .hero-actions .btn { width: 100%; }
            .security-window { transform: none; }
            .window-body { padding: 15px; }
            .float-badge { right: -5px; bottom: -22px; }
            .trust-inner { justify-content: flex-start; gap: 15px 22px; font-size: 10px; }
            .section { padding: 70px 0; }
            .features { grid-template-columns: 1fr; }
            .feature-card { padding: 23px; }
            .dash-stats { gap: 7px; }
            .stat { padding: 10px 8px; }
            .stat strong { font-size: 18px; }
            .cta { padding-bottom: 70px; }
            .cta-panel { align-items: flex-start; flex-direction: column; padding: 32px 25px; }
            .cta-panel .btn { width: 100%; }
            .footer-inner { align-items: flex-start; flex-direction: column; }
            .footer-links { flex-wrap: wrap; gap: 14px 20px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container nav">
            <a class="brand" href="{{ url('/') }}" aria-label="MailShield, accueil">
                    <img src="{{ asset('logo/logo.png') }}" alt="Logo MailShield" width="50" height="50">
                <span>Mail<span>Shield</span></span>
            </a>

            <nav class="nav-links" id="mobile-navigation" aria-label="Navigation principale">
                <a href="#fonctionnalites">Fonctionnalités</a>
                <a href="#fonctionnement">Comment ça marche</a>
                <a href="{{ route('installation.guide') }}">Guide d'installation</a>
                <!-- <a href="{{ route('privacy-policy') }}" target="_blank">Politique de confidentialité</a> -->
                <div class="mobile-nav-actions">
                    @auth
                        <a class="btn btn-outline" href="{{ url('/dashboard') }}">Mon espace</a>
                    @else
                        @if (Route::has('login'))
                            <a class="btn btn-outline" href="{{ route('login') }}">Connexion</a>
                        @endif
                        @if (Route::has('register'))
                            <a class="btn btn-primary" href="{{ route('register') }}">Créer un compte</a>
                        @endif
                    @endauth
                </div>
            </nav>

            <button class="menu-toggle" type="button" aria-label="Ouvrir le menu" aria-controls="mobile-navigation" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
    </header>

    <main>
        <section class="hero" id="protection">
            <div class="container hero-grid">
                <div class="hero-content">
                    <div class="eyebrow"><span class="eyebrow-dot"></span> Votre vigilance email, renforcée</div>
                    <h1>Les menaces se cachent dans vos emails. <em>Repérez-les.</em></h1>
                    <p class="hero-copy">
                        MailShield vous aide à identifier les emails suspects, les tentatives de phishing et les liens dangereux directement dans Gmail. Prenez une décision plus éclairée avant de cliquer.
                    </p>
                    <div class="hero-actions">
                        @auth
                            <a class="btn btn-primary" href="{{ url('/dashboard') }}">
                                Accéder à mon espace
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        @else
                            @if (Route::has('register'))
                                <a class="btn btn-primary" href="{{ route('register') }}">
                                    Commencer avec MailShield
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </a>
                            @endif
                        @endauth
                        <a class="btn btn-white" href="#fonctionnement">Découvrir le fonctionnement</a>
                    </div>
                    <div class="hero-note">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Conçu pour fonctionner avec Gmail sur ordinateur.
                    </div>
                </div>

                <div class="visual-wrap" aria-label="Illustration d'une analyse de sécurité email">
                    <div class="glow"></div>
                    <div class="security-window">
                        <div class="window-top">
                            <span class="window-dot"></span><span class="window-dot"></span><span class="window-dot"></span>
                            <span class="window-title">MAILSHIELD · ANALYSE DE SÉCURITÉ</span>
                        </div>
                        <div class="window-body">
                            <div class="scan-label"><span>Analyse d'un message</span><span class="live">Analyse terminée</span></div>
                            <div class="mail-card">
                                <div class="mail-head">
                                    <div class="avatar">S</div>
                                    <div><div class="mail-from">Service de sécurité</div><div class="mail-address">support@secure-account-example.com</div></div>
                                </div>
                                <div class="mail-subject">Action requise : vérifiez votre compte</div>
                                <p class="mail-text">Une activité inhabituelle a été détectée. Consultez le lien ci-dessous pour vérifier vos informations.</p>
                                <span class="fake-link">https://secure-account-check.example</span>
                            </div>
                            <div class="risk-result">
                                <div class="risk-icon">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 8v5m0 3h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </div>
                                <div><div class="risk-title">Message potentiellement dangereux</div><div class="risk-desc">Lien suspect · Vérifiez avant toute action</div></div>
                                <div class="score">85/100</div>
                            </div>
                        </div>
                    </div>
                    <div class="float-badge">
                        <span class="float-check">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span>Une vigilance supplémentaire<br><span style="color:#8292a8;font-weight:500">à chaque email analysé</span></span>
                    </div>
                </div>
            </div>
        </section>

        <div class="trust-strip">
            <div class="container trust-inner">
                <span class="trust-item"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 19 6v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.8"/></svg> Analyse des emails</span>
                <span class="trust-item"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 14a5 5 0 0 0 7.1 0l3-3a5 5 0 0 0-7.1-7.1l-1.7 1.7M14 10a5 5 0 0 0-7.1 0l-3 3A5 5 0 0 0 11 20.1l1.7-1.7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg> Vérification des liens</span>
                <span class="trust-item"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3v18m-7-9h14M5 5l14 14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg> Évaluation des risques</span>
                <span class="trust-item"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 19V5m0 14h16M8 15l3-4 3 2 5-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg> Historique des analyses</span>
            </div>
        </div>

        <section class="section" id="fonctionnalites">
            <div class="container">
                <div class="section-heading">
                    <div class="kicker">Une meilleure lecture des risques</div>
                    <h2>Gardez un œil sur les menaces qui comptent</h2>
                    <p>MailShield examine plusieurs signaux d'un message pour vous aider à repérer les comportements inhabituels et à éviter les pièges courants.</p>
                </div>
                <div class="features">
                    <article class="feature-card">
                        <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6.5 12 13l8-6.5M5 5h14a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                        <h3>Détection du phishing</h3>
                        <p>Repérez les messages qui utilisent des demandes urgentes, des formulations trompeuses ou des indices associés aux tentatives d'hameçonnage.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 14a5 5 0 0 0 7.1 0l3-3a5 5 0 0 0-7.1-7.1l-1.7 1.7M14 10a5 5 0 0 0-7.1 0l-3 3A5 5 0 0 0 11 20.1l1.7-1.7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></div>
                        <h3>Analyse des liens</h3>
                        <p>Examinez les adresses web présentes dans les emails et recevez un avertissement lorsqu'un lien présente des signaux suspects.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 19 6v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                        <h3>Évaluation du niveau de risque</h3>
                        <p>Obtenez un score et un niveau de risque pour mieux comprendre les signaux détectés et adapter votre comportement.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 5h16v14H4zM8 9h8M8 13h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                        <h3>Alertes contextualisées</h3>
                        <p>Lorsqu'un lien paraît dangereux, MailShield peut afficher un avertissement avant de poursuivre la navigation.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 19V5m0 14h16M8 15l3-4 3 2 5-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                        <h3>Historique des analyses</h3>
                        <p>Retrouvez les analyses enregistrées dans votre espace et suivez les risques détectés au fil de votre utilisation.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 21h8m-4-4v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></div>
                        <h3>Extension pour ordinateur</h3>
                        <p>Utilisez MailShield avec Gmail dans votre navigateur Chrome sur ordinateur, sans changer vos habitudes de messagerie.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section section-soft" id="fonctionnement">
            <div class="container how-grid">
                <div class="how-copy">
                    <div class="kicker">Simple à prendre en main</div>
                    <h2>Votre vigilance, en quelques étapes</h2>
                    <p>MailShield s'intègre à votre utilisation de Gmail sur ordinateur. L'extension analyse les éléments disponibles dans le message ouvert et vous présente les signaux de risque détectés.</p>
                    <div class="steps">
                        <div class="step">
                            <span class="step-number">01</span>
                            <div><h3>Créez votre compte</h3><p>Inscrivez-vous sur MailShield pour accéder à votre espace personnel.</p></div>
                        </div>
                        <div class="step">
                            <span class="step-number">02</span>
                            <div><h3>Installez l'extension Chrome</h3><p>Suivez le guide d'installation pour activer MailShield dans Gmail sur votre ordinateur.</p></div>
                        </div>
                        <div class="step">
                            <span class="step-number">03</span>
                            <div><h3>Analysez vos emails</h3><p>Consultez les alertes et les niveaux de risque avant d'interagir avec un message ou un lien.</p></div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="dash-top"><span class="dash-title">Aperçu de votre suivi sécurité</span><span class="dash-status">Suivi activé</span></div>
                    <div class="dash-stats">
                        <div class="stat"><strong>24</strong><span>Analyses</span></div>
                        <div class="stat"><strong>18</strong><span>Faible risque</span></div>
                        <div class="stat"><strong>06</strong><span>À vérifier</span></div>
                    </div>
                    <div class="dash-row"><span>Newsletter hebdomadaire</span><span class="pill pill-safe">Risque faible</span></div>
                    <div class="dash-row"><span>Vérification de votre compte</span><span class="pill pill-risk">Risque élevé</span></div>
                    <div class="dash-row"><span>Confirmation de commande</span><span class="pill pill-safe">Risque faible</span></div>
                    <div class="dash-row"><span>Document partagé</span><span class="pill pill-risk">À vérifier</span></div>
                    <p style="margin:14px 0 0;color:#91a0b4;font-size:10px;line-height:1.6">Illustration indicative de l'espace de suivi. Les données réelles dépendent de vos analyses.</p>
                </div>
            </div>
        </section>

        <section class="cta">
            <div class="container">
                <div class="cta-panel">
                    <div>
                        <h2>Avant de cliquer, prenez une seconde pour vérifier.</h2>
                        <p>Ajoutez une couche de vigilance à votre utilisation de Gmail avec MailShield.</p>
                    </div>
                    @auth
                        <a class="btn btn-white" href="{{ url('/dashboard') }}">Accéder à mon espace</a>
                    @else
                        @if (Route::has('register'))
                            <a class="btn btn-white" href="{{ route('register') }}">Créer mon compte</a>
                        @elseif (Route::has('login'))
                            <a class="btn btn-white" href="{{ route('login') }}">Se connecter</a>
                        @endif
                    @endauth
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-inner">
            <div>
                <div class="footer-brand">Mail<span>Shield</span></div>
                <div class="footer-copy" style="margin-top:6px">Une vigilance supplémentaire pour vos emails.</div>
            </div>
            <div class="footer-links">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}">Connexion</a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">Créer un compte</a>
                @endif
                @if (Route::has('installation.guide'))
                    <a href="{{ route('installation.guide') }}">Guide d'installation</a>
                @endif
                @if (Route::has('privacy-policy'))
                    <a href="{{ route('privacy-policy') }}" target="_blank">Confidentialité</a>
                @endif
                <a href="mailto:contact@mailshieldapp.com">Nous contacter</a>
            </div>
            <div class="footer-copy">© {{ date('Y') }} MailShield. Tous droits réservés.</div>
        </div>
    </footer>
    <script>
        (() => {
            const menuButton = document.querySelector('.menu-toggle');
            const navigation = document.querySelector('#mobile-navigation');

            if (!menuButton || !navigation) return;

            const closeMenu = () => {
                navigation.classList.remove('is-open');
                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.setAttribute('aria-label', 'Ouvrir le menu');
            };

            menuButton.addEventListener('click', () => {
                const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
                navigation.classList.toggle('is-open', !isOpen);
                menuButton.setAttribute('aria-expanded', String(!isOpen));
                menuButton.setAttribute('aria-label', isOpen ? 'Ouvrir le menu' : 'Fermer le menu');
            });

            navigation.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', closeMenu);
            });

            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') closeMenu();
            });
        })();
    </script>
</body>
</html>
