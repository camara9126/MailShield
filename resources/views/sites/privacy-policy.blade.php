
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Politique de confidentialité — MailShield</title>

    <meta name="description" content="Découvrez comment MailShield traite, utilise et protège les données dans le cadre de son service de protection contre le phishing sur Gmail.">

    <link rel="icon" href="{{ asset('logo/logo.png') }}">
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --text: #172033;
            --muted: #64748b;
            --background: #f5f7fb;
            --border: #e5eaf2;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.75;
        }

        header {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 20px 7%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text);
            font-size: 22px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            font-size: 21px;
        }

        .hero {
            background: linear-gradient(135deg, #172554, #2563eb);
            color: white;
            padding: 65px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: clamp(30px, 5vw, 42px);
            margin-bottom: 12px;
        }

        .hero p {
            max-width: 650px;
            margin: auto;
            color: #dbeafe;
        }

        .container {
            width: min(900px, 92%);
            margin: 45px auto;
        }

        .policy {
            background: var(--white);
            padding: 45px;
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(15, 23, 42, 0.04);
        }

        .updated {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 30px;
        }

        section {
            margin-bottom: 32px;
        }

        h2 {
            color: #1e40af;
            font-size: 20px;
            margin-bottom: 12px;
        }

        p {
            margin-bottom: 12px;
        }

        ul {
            padding-left: 24px;
            margin: 12px 0;
        }

        li {
            margin-bottom: 8px;
        }

        a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
        }

        .notice {
            background: #eff6ff;
            border-left: 4px solid var(--primary);
            padding: 18px 20px;
            border-radius: 8px;
            margin: 20px 0;
        }

        footer {
            text-align: center;
            padding: 30px 15px;
            color: var(--muted);
            font-size: 14px;
        }

        @media (max-width: 600px) {
            header {
                padding: 16px 5%;
            }

            .hero {
                padding: 48px 20px;
            }

            .container {
                margin: 25px auto;
            }

            .policy {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="{{ url('/') }}" class="brand">
        <span class="text-xl font-bold "><img src="{{ asset('logo/logo.png') }}" width="40" alt=""></span>
        MailShield
    </a>
</header>

<div class="hero">
    <h1>Politique de confidentialité</h1>
    <p>
        La protection de vos données et le respect de votre vie privée
        sont des éléments essentiels de MailShield.
    </p>
</div>

<main class="container">
    <article class="policy">

        <p class="updated">
            Dernière mise à jour : 14 décembre 2026
        </p>

        <section>
            <h2>1. Présentation</h2>

            <p>
                MailShield est une extension pour Google Chrome conçue
                pour aider les utilisateurs à identifier les emails
                suspects, les tentatives de phishing et les liens
                potentiellement dangereux dans Gmail.
            </p>

            <p>
                La présente politique explique quelles données sont
                traitées, comment elles sont utilisées et dans quelles
                conditions elles sont transmises et conservées.
            </p>

            <p>
                En utilisant MailShield, vous reconnaissez avoir pris
                connaissance de cette politique de confidentialité.
            </p>
        </section>

        <section>
            <h2>2. Données traitées par MailShield</h2>

            <p>
                Pour effectuer ses analyses, MailShield traite certaines
                informations relatives aux emails consultés dans Gmail.
            </p>

            <p>Ces informations peuvent comprendre :</p>

            <ul>
                <li>L'adresse de l'expéditeur ;</li>
                <li>Le nom affiché de l'expéditeur ;</li>
                <li>L'objet de l'email ;</li>
                <li>Le contenu du message, utilisé localement pour l'analyse ;</li>
                <li>Les liens présents dans le message, examinés localement ;</li>
                <li>Les noms et extensions des pièces jointes, lorsqu'ils sont disponibles pour l'analyse.</li>
            </ul>

            <p>
                MailShield traite également les informations nécessaires
                au fonctionnement de votre compte, notamment votre nom,
                votre adresse email et les données d'authentification.
            </p>
        </section>

        <section>
            <h2>3. Analyse locale des emails</h2>

            <p>
                L'analyse de sécurité est effectuée localement dans
                votre navigateur Chrome à partir des informations
                accessibles dans l'email ouvert.
            </p>

            <p>
                Cette analyse examine notamment l'expéditeur, les liens,
                le contenu du message, certains éléments contextuels
                et les caractéristiques des pièces jointes.
            </p>

            <div class="notice">
                <strong>Important :</strong>
                le corps complet de l'email et le contenu des pièces
                jointes ne sont pas inclus dans les données envoyées
                au serveur par le mécanisme d'enregistrement des analyses
                de la version actuelle de l'extension.
            </div>
        </section>

        <section>
            <h2>4. Données transmises au serveur</h2>

            <p>
                Lorsque vous êtes connecté à votre compte MailShield,
                l'extension peut transmettre au serveur les informations
                nécessaires à l'enregistrement et à la consultation
                de votre historique d'analyses.
            </p>

            <p>Les informations transmises comprennent notamment :</p>

            <ul>
                <li>L'adresse de l'expéditeur ;</li>
                <li>Le nom de l'expéditeur ;</li>
                <li>L'objet de l'email ;</li>
                <li>Le score de risque calculé ;</li>
                <li>Le niveau de risque détecté ;</li>
                <li>Les signaux de détection et leurs messages associés.</li>
            </ul>

            <p>
                Ces données permettent d'enregistrer les résultats,
                de présenter votre historique et de faire fonctionner
                les fonctionnalités liées à votre compte.
            </p>
        </section>

        <section>
            <h2>5. Stockage des données</h2>

            <p>
                MailShield utilise deux espaces de stockage distincts :
            </p>

            <ul>
                <li>
                    <strong>Dans votre navigateur :</strong>
                    l'extension conserve localement certaines informations,
                    notamment l'historique des analyses et le jeton
                    nécessaire à la connexion.
                </li>
                <li>
                    <strong>Sur le serveur MailShield :</strong>
                    les informations de compte et les résultats d'analyses
                    transmis par l'extension sont enregistrés afin de
                    fournir les fonctionnalités du service.
                </li>
            </ul>

            <p>
                Les données locales sont soumises aux mécanismes de
                stockage et de gestion de Chrome. Les données serveur
                sont soumises aux opérations techniques et aux règles
                de gestion du service MailShield.
            </p>
        </section>

        <section>
            <h2>6. Utilisation des données</h2>

            <p>Les données traitées sont utilisées pour :</p>

            <ul>
                <li>Analyser les emails et identifier les risques potentiels ;</li>
                <li>Afficher les avertissements de sécurité ;</li>
                <li>Enregistrer et consulter l'historique des analyses ;</li>
                <li>Gérer les comptes utilisateurs et leur authentification ;</li>
                <li>Appliquer les limites et fonctionnalités liées aux abonnements ;</li>
                <li>Assurer le fonctionnement et le suivi technique du service.</li>
            </ul>

            <p>
                Les données ne sont pas utilisées pour rédiger ou envoyer
                des emails à votre place.
            </p>
        </section>

        <section>
            <h2>7. Accès et communication des données</h2>

            <p>
                Les informations transmises au serveur sont traitées
                dans le cadre du fonctionnement de MailShield.
                L'accès à ces informations doit être limité aux besoins
                de gestion, de maintenance et d'assistance du service.
            </p>

            <p>
                Pour toute question concernant l'accès à vos données
                ou leur utilisation, vous pouvez contacter l'équipe
                MailShield à l'adresse indiquée à la fin de cette politique.
            </p>
        </section>

        <section>
            <h2>8. Sécurité</h2>

            <p>
                MailShield met en œuvre des mécanismes techniques destinés
                à protéger les échanges entre l'extension et son serveur,
                ainsi que l'accès aux fonctionnalités nécessitant une
                authentification.
            </p>

            <p>
                Toutefois, aucun système informatique ou moyen de
                transmission de données ne peut garantir une sécurité
                absolue.
            </p>
        </section>

        <section>
            <h2>9. Conservation et suppression des données</h2>

            <p>
                Les résultats d'analyses enregistrés sur le serveur
                sont conservés dans le cadre du fonctionnement de votre
                compte MailShield.
            </p>

            <p>
                Pour toute demande concernant la consultation,
                la rectification ou la suppression de vos données
                personnelles, vous pouvez contacter MailShield.
                Votre demande sera examinée selon les possibilités
                techniques du service et les obligations applicables.
            </p>
        </section>

        <section>
            <h2>10. Autorisations de l'extension Chrome</h2>

            <p>
                MailShield demande certaines autorisations nécessaires
                à son fonctionnement :
            </p>

            <ul>
                <li>
                    <strong>Accès au stockage :</strong>
                    pour conserver localement les informations
                    nécessaires au fonctionnement de l'extension.
                </li>
                <li>
                    <strong>Accès aux pages Gmail :</strong>
                    pour analyser les emails affichés dans Gmail
                    et présenter les avertissements de sécurité.
                </li>
                <li>
                    <strong>Communication avec le serveur MailShield :</strong>
                    pour authentifier votre compte et enregistrer
                    les résultats d'analyses.
                </li>
            </ul>

            <p>
                MailShield n'a pas besoin d'accéder aux autres sites
                web pour effectuer son analyse Gmail.
            </p>
        </section>

        <section>
            <h2>11. Services tiers</h2>

            <p>
                MailShield fonctionne comme une extension indépendante
                de Google Chrome et s'intègre à l'interface de Gmail.
                Gmail est un service fourni par Google et reste soumis
                à ses propres conditions et à sa propre politique
                de confidentialité.
            </p>

            <p>
                MailShield n'est ni développé ni approuvé par Google.
            </p>
        </section>

        <section>
            <h2>12. Modifications de cette politique</h2>

            <p>
                Cette politique de confidentialité peut être mise à jour
                pour tenir compte de l'évolution des fonctionnalités,
                des pratiques de traitement des données ou des exigences
                légales.
            </p>

            <p>
                La date de dernière mise à jour sera indiquée en haut
                de cette page.
            </p>
        </section>

        <section>
            <h2>13. Contact</h2>

            <p>
                Pour toute question, demande ou réclamation concernant
                cette politique de confidentialité ou le traitement
                de vos données personnelles, vous pouvez nous contacter :
            </p>

            <p>
                <strong>Email :</strong>
                <a href="mailto:contact@mailshieldapp.com">
                    contact@mailshieldapp.com
                </a>
            </p>

            <p>
                Site web :
                <a href="https://mailshieldapp.com">
                    https://mailshieldapp.com
                </a>
            </p>
        </section>

    </article>
</main>

<footer>
    © {{ date('Y') }} MailShield. Tous droits réservés.
</footer>

</body>
</html>