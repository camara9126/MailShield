
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Choisir un paiement - MailShield</title>

    <link rel="icon" href="{{ asset('logo/logo.png') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #eef4ff, #f8fafc);
            color: #172033;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .container {
            width: 100%;
            max-width: 510px;
            background: #fff;
            padding: 38px;
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(15, 23, 42, .08);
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

        .brand {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #155eef;
            margin-bottom: 28px;
        }

        .security-badge {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            width: fit-content;
            margin: 0 auto 18px;
            padding: 8px 13px;
            border-radius: 30px;
            background: #ecfdf5;
            color: #047857;
            font-size: 12px;
            font-weight: bold;
        }

        h1 {
            text-align: center;
            font-size: 25px;
            margin-bottom: 12px;
            color: #172033;
        }

        .description {
            text-align: center;
            color: #64748b;
            line-height: 1.7;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .price-card {
            background: #f1f6ff;
            border: 1px solid #dbeafe;
            border-radius: 15px;
            padding: 23px;
            text-align: center;
            margin-bottom: 28px;
        }

        .price-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .price {
            font-size: 36px;
            font-weight: bold;
            color: #155eef;
        }

        .duration {
            color: #64748b;
            font-size: 13px;
            margin-top: 7px;
        }

        .payment-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 13px;
            color: #334155;
        }

        .payment-button {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 19px;
            background: #fff;
            border: 1px solid #dbeafe;
            border-radius: 13px;
            cursor: pointer;
            transition: .2s ease;
            text-align: left;
        }

        .payment-button:hover {
            border-color: #155eef;
            background: #f8faff;
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(21, 94, 239, .09);
        }

        .payment-info {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .payment-icon {
            width: 45px;
            height: 45px;
            border-radius: 11px;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .payment-text strong {
            display: block;
            color: #172033;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .payment-text span {
            display: block;
            color: #64748b;
            font-size: 12px;
        }

        .arrow {
            font-size: 21px;
            color: #155eef;
        }

        .notice {
            display: flex;
            gap: 10px;
            background: #fff7ed;
            color: #9a3412;
            padding: 14px;
            border-radius: 11px;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 20px;
        }

        .notice-icon {
            font-size: 18px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 27px;
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .back:hover {
            color: #155eef;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 27px 21px;
            }

            h1 {
                font-size: 22px;
            }

            .price {
                font-size: 31px;
            }
        }
    </style>
</head>

<body>

    <main class="container">

        <div class="logo">
            <img src="{{ asset('logo/logo.png') }}" alt="Logo MailShield">
        </div>

        <div class="security-badge">
            🛡️ Paiement sécurisé
        </div>

        <h1>Passer à Premium</h1>

        <p class="description">
            Débloquez toute la puissance de MailShield et profitez
            d'une protection avancée de vos e-mails pendant 30 jours.
        </p>

        <div class="price-card">
            <div class="price-label">Votre abonnement Premium</div>

            <div class="price">2 000 FCFA</div>

            <div class="duration">Valable pendant 30 jours</div>
        </div>

        <div class="payment-title">
            Choisissez votre moyen de paiement
        </div>

        <form action="{{ route('subscription.payment-method') }}" method="POST">
            @csrf

            <button type="submit" class="payment-button">

                <div class="payment-info">

                    <div class="payment-icon">
                        💳
                    </div>

                    <div class="payment-text">
                        <strong>Payer avec SasPay</strong>
                        <span>Orange Money, Wave et autres moyens disponibles</span>
                    </div>

                </div>

                <span class="arrow">›</span>

            </button>

        </form>

        <div class="notice">
            <span class="notice-icon">ℹ️</span>

            <span>
                Après avoir cliqué sur le bouton, vous serez redirigé
                vers SasPay. Conservez votre référence MailShield et
                renseignez-la dans le formulaire de paiement.
                Votre abonnement sera activé après confirmation du paiement.
            </span>
        </div>

        <a href="{{ route('subscription') }}" class="back">
            ← Retour à mes abonnements
        </a>

        <div class="footer">
            © {{ date('Y') }} MailShield — Protection intelligente des e-mails.
        </div>

    </main>

</body>
</html>
