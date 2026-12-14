
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification de votre adresse email</title>
</head>
<body style="margin:0; padding:0; background:#f1f5f9; font-family:Arial, sans-serif; color:#1e293b;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 15px;">
        <tr>
            <td align="center">

                <table width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:560px; background:#ffffff; border-radius:14px; overflow:hidden;">

                    <!-- En-tête -->
                    <tr>
                        <td align="center" style="background:#0f172a; padding:30px;">
                            <h1 style="margin:0; color:#ffffff; font-size:28px;">
                                <img src="https://mailshieldapp.com/logo/logo.png"
                                 width="100" height="100" alt="MailShield Logo" style="display:block; margin:0 auto; border-radius:50%;">
                                MailShield
                            </h1>
                            <p style="margin:8px 0 0; color:#cbd5e1; font-size:13px;">
                                Votre sécurité numérique, notre priorité.
                            </p>
                        </td>
                    </tr>

                    <!-- Contenu -->
                    <tr>
                        <td style="padding:40px 35px;">

                            <h2 style="margin:0 0 20px; color:#0f172a; font-size:23px;">
                                Bienvenue sur MailShield !
                            </h2>

                            <p style="font-size:15px; line-height:1.7;">
                                Bonjour,
                            </p>

                            <p style="font-size:15px; line-height:1.7; color:#475569;">
                                Merci d’avoir créé votre compte MailShield.
                                Nous sommes ravis de vous accompagner dans la
                                protection de votre boîte Gmail contre le phishing
                                et les emails suspects.
                            </p>

                            <p style="font-size:15px; line-height:1.7; color:#475569;">
                                Pour activer votre compte, veuillez confirmer
                                votre adresse email en cliquant sur le bouton ci-dessous.
                            </p>

                            <!-- Bouton -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" style="padding:25px 0;">
                                        <a href="{{ $url }}"
                                            style="display:inline-block; background:#2563eb;
                                            color:#ffffff; text-decoration:none;
                                            padding:16px 30px; border-radius:8px;
                                            font-size:15px; font-weight:bold;">
                                            Vérifier mon adresse email
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="font-size:13px; line-height:1.6; color:#64748b;">
                                Ce lien de vérification est valable pendant
                                60 minutes.
                            </p>

                            <p style="font-size:13px; line-height:1.6; color:#64748b;">
                                Si le bouton ne fonctionne pas, copiez et collez
                                le lien ci-dessous dans votre navigateur :
                            </p>

                            <p style="font-size:12px; line-height:1.6; word-break:break-all;">
                                <a href="{{ $url }}" style="color:#2563eb;">
                                    {{ $url }}
                                </a>
                            </p>

                            <p style="font-size:14px; line-height:1.6; color:#475569;">
                                Si vous n’êtes pas à l’origine de cette inscription,
                                vous pouvez ignorer cet email.
                            </p>

                            <p style="margin-top:30px; font-size:14px; line-height:1.6;">
                                Cordialement,<br>
                                <strong>L’équipe MailShield</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Pied de page -->
                    <tr>
                        <td align="center"
                            style="background:#f8fafc; padding:22px; border-top:1px solid #e2e8f0;">

                            <p style="margin:0 0 8px; font-size:12px; color:#64748b;">
                                © {{ date('Y') }} MailShield. Tous droits réservés.
                            </p>

                            <p style="margin:0; font-size:12px;">
                                <a href="https://mailshieldapp.com"
                                    style="color:#2563eb; text-decoration:none;">
                                    mailshieldapp.com
                                </a>
                                &nbsp;|&nbsp;
                                <a href="mailto:contact@mailshieldapp.com"
                                    style="color:#2563eb; text-decoration:none;">
                                    Nous contacter
                                </a>
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
