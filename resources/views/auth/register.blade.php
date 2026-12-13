
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Créer un compte — MailShield</title>

    <link rel="icon" href="{{ asset('logo/logo.png') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            min-height: 100vh;
            background: #f4f7fb;
            color: #1e293b;
            display: flex;
            flex-direction: column;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 17px 5%;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 23px;
            font-weight: 800;
            color: #172554;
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

        .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 20px;
        }

        .register-container {
            width: 100%;
            max-width: 480px;
        }

        .register-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 15px 45px rgba(15, 23, 42, 0.05);
        }

        .register-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .register-icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 17px;
            display: grid;
            place-items: center;
            border-radius: 18px;
            background: #eff6ff;
            font-size: 29px;
        }

        .register-header h1 {
            color: #172554;
            font-size: 27px;
            margin-bottom: 9px;
        }

        .register-header p {
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            color: #334155;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #1e293b;
            outline: none;
            transition: 0.2s;
            background: white;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 7px;
        }

        .btn-register {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 5px;
        }

        .btn-register:hover {
            background: #1e40af;
            transform: translateY(-1px);
        }

        .login-text {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: #64748b;
        }

        .login-link {
            color: #2563eb;
            font-weight: 700;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        .register-footer {
            text-align: center;
            padding: 22px;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 520px) {
            .main-content {
                padding: 30px 15px;
            }

            .register-card {
                padding: 28px 22px;
                border-radius: 16px;
            }

            .register-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="navbar">
        <a href="{{ url('/') }}" class="logo">
            <span class=""><img src="{{ asset('logo/logo.png') }}" width="40" alt=""></span>
            MailShield
        </a>
    </header>

    <!-- REGISTER -->
    <main class="main-content">

        <div class="register-container">

            <div class="register-card">

                <div class="register-header">
                    <div class="register-icon">👤</div>

                    <h1>Créer votre compte</h1>

                    <p>Rejoignez MailShield et gérez vos analyses email.</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- NAME -->
                    <div class="form-group">
                        <label for="name">Nom complet</label>

                        <input
                            id="name"
                            class="form-control"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Votre nom complet"
                            required
                            autofocus
                            autocomplete="name"
                        >

                        @if ($errors->has('name'))
                            <p class="field-error">
                                {{ $errors->first('name') }}
                            </p>
                        @endif
                    </div>

                    <!-- EMAIL -->
                    <div class="form-group">
                        <label for="email">Adresse email</label>

                        <input
                            id="email"
                            class="form-control"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="exemple@email.com"
                            required
                            autocomplete="username"
                        >

                        @if ($errors->has('email'))
                            <p class="field-error">
                                {{ $errors->first('email') }}
                            </p>
                        @endif
                    </div>

                    <!-- PASSWORD -->
                    <div class="form-group">
                        <label for="password">Mot de passe</label>

                        <input
                            id="password"
                            class="form-control"
                            type="password"
                            name="password"
                            placeholder="Choisissez un mot de passe"
                            required
                            autocomplete="new-password"
                        >

                        @if ($errors->has('password'))
                            <p class="field-error">
                                {{ $errors->first('password') }}
                            </p>
                        @endif
                    </div>

                    <!-- PASSWORD CONFIRMATION -->
                    <div class="form-group">
                        <label for="password_confirmation">
                            Confirmer le mot de passe
                        </label>

                        <input
                            id="password_confirmation"
                            class="form-control"
                            type="password"
                            name="password_confirmation"
                            placeholder="Confirmez votre mot de passe"
                            required
                            autocomplete="new-password"
                        >

                        @if ($errors->has('password_confirmation'))
                            <p class="field-error">
                                {{ $errors->first('password_confirmation') }}
                            </p>
                        @endif
                    </div>

                    <!-- SUBMIT -->
                    <button type="submit" class="btn-register">
                        Créer mon compte →
                    </button>

                </form>

                <div class="login-text">
                    Vous avez déjà un compte ?

                    <a href="{{ route('login') }}" class="login-link">
                        Se connecter
                    </a>
                </div>

            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="register-footer">
        © {{ date('Y') }} MailShield. Tous droits réservés.
    </footer>

</body>
</html>
