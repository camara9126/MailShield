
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
            background: #f4f7fb;
            color: #172033;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .container {
            width: 100%;
            max-width: 520px;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, .07);
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
            font-size: 25px;
            font-weight: bold;
            color: #155eef;
        }

        h1 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .description {
            text-align: center;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .price {
            text-align: center;
            font-size: 34px;
            font-weight: bold;
            color: #155eef;
            margin-bottom: 30px;
        }

        .payment-option {
            display: block;
            text-decoration: none;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 15px;
            transition: .2s;
        }

        .payment-option:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, .07);
        }

        .orange {
            border-left: 5px solid #f97316;
        }

        .wave {
            border-left: 5px solid #2563eb;
        }

        .payment-option strong {
            display: block;
            font-size: 18px;
            margin-bottom: 7px;
            color: #172033;
        }

        .payment-option span {
            color: #64748b;
            font-size: 14px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #64748b;
            text-decoration: none;
        }

        .notice {
            background: #fff7ed;
            color: #9a3412;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <main class="container">

        <div class="logo">🛡️ MailShield</div>

        <h1>Renouveler Premium</h1>

        <p class="description">
            Choisissez votre moyen de paiement pour profiter
            de toutes les fonctionnalités Premium pendant 30 jours.
        </p>

        <div class="price">2 000 FCFA</div>

        <form action="{{ route('subscription.payment-method') }}" method="POST">
            @csrf
            <input type="hidden" name="payment_method" value="orange_money">

            <button type="submit" class="payment-option orange">
                <strong>🟠 Orange Money</strong>
                <span>Payer avec Orange Money</span>
            </button>
        </form>

        <form action="{{ route('subscription.payment-method') }}" method="POST">
            @csrf
            <input type="hidden" name="payment_method" value="wave">

            <button type="submit" class="payment-option wave">
                <strong>🔵 Wave</strong>
                <span>Payer avec Wave</span>
            </button>
        </form>

        <div class="notice">
            Après votre paiement, revenez sur MailShield pour
            transmettre votre référence de transaction.
            Votre abonnement sera activé après vérification.
        </div>

        <a href="{{ route('subscription') }}" class="back">
            ← Retour à mes abonnements
        </a>

    </main>

</body>
</html>
