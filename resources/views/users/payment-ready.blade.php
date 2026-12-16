<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Préparer mon paiement — MailShield</title>

    <link rel="icon" href="{{ asset('logo/logo.png') }}">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .logo {
            display: flex;
            justify-content: center;
            margin-bottom: 28px;
        }

        .logo img {
            width: 65px;
            height: 65px;
            object-fit: contain;
        }

        .card {
            background: white;
            width: 100%;
            max-width: 480px;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,.07);
        }

        h1 {
            font-size: 25px;
            color: #172554;
            margin-bottom: 12px;
        }

        p {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .price {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 25px;
        }

        .reference {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .reference strong {
            display: block;
            color: #1e40af;
            margin-bottom: 10px;
        }

        .reference code {
            display: block;
            font-size: 18px;
            font-weight: bold;
            color: #172554;
            overflow-wrap: anywhere;
        }

        button, .pay-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .copy-button {
            background: #e2e8f0;
            color: #1e293b;
            margin-bottom: 15px;
        }

        .pay-button {
            background: #2563eb;
            color: white;
        }

        .notice {
            margin-top: 20px;
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>

<body>
    <div class="card">

        <div class="logo">
            <img src="{{ asset('logo/logo.png') }}" alt="Logo MailShield">
        </div>

        <h1>Finaliser mon abonnement Premium</h1>

        <p>
            Votre demande Premium est prête.
            Conservez votre référence avant de poursuivre le paiement.
        </p>

        <div class="price">2 000 FCFA / 30 jours</div>

        <div class="reference">
            <strong>Votre référence MailShield</strong>
            <code id="reference">{{ $subscription->merchant_reference }}</code>
        </div>

        <button class="copy-button" onclick="copyReference()">
            Copier ma référence
        </button>

        <a href="{{ $paymentUrl }}" class="pay-button">
            Continuer vers SasPay
        </a>

        <p class="notice">
            Sur SasPay, saisissez exactement votre référence MailShield
            dans le champ obligatoire prévu à cet effet.
            Votre abonnement sera activé après confirmation du paiement.
        </p>
    </div>

    <script>
        function copyReference() {
            const reference = document.getElementById('reference').textContent.trim();

            navigator.clipboard.writeText(reference).then(() => {
                alert('Référence copiée !');
            }).catch(() => {
                alert('Impossible de copier automatiquement. Veuillez sélectionner la référence.');
            });
        }
    </script>
</body>
</html>
