
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion — MailShield</title>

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
            padding: 55px 20px;
        }

        .login-container {
            width: 100%;
            max-width: 460px;
        }

        .login-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 38px;
            box-shadow: 0 15px 45px rgba(15, 23, 42, 0.05);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 18px;
            display: grid;
            place-items: center;
            border-radius: 18px;
            background: #eff6ff;
            font-size: 30px;
        }

        .login-header h1 {
            color: #172554;
            font-size: 27px;
            margin-bottom: 9px;
        }

        .login-header p {
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 21px;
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
            background: #fff;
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

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 25px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #64748b;
            font-size: 13px;
            cursor: pointer;
        }

        .remember-label input {
            width: 16px;
            height: 16px;
            accent-color: #2563eb;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 13px;
            font-weight: 600;
            color: #2563eb;
        }

        .forgot-link:hover,
        .register-link:hover {
            text-decoration: underline;
        }

        .btn-login {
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
        }

        .btn-login:hover {
            background: #1e40af;
            transform: translateY(-1px);
        }

        .register-text {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #64748b;
        }

        .register-link {
            color: #2563eb;
            font-weight: 700;
        }

        .login-footer {
            text-align: center;
            padding: 22px;
            color: #94a3b8;
            font-size: 12px;
        }

        .session-status {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            padding: 12px 14px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 22px;
        }

        @media (max-width: 520px) {
            .main-content {
                padding: 35px 15px;
            }

            .login-card {
                padding: 28px 22px;
                border-radius: 16px;
            }

            .login-header h1 {
                font-size: 24px;
            }

            .remember-row {
                align-items: flex-start;
                flex-direction: column;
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

    <!-- LOGIN -->
    <main class="main-content">

        <div class="login-container">

            <div class="login-card">

                <div class="login-header">
                    <div class="login-icon">🔐</div>

                    <h1>Bienvenue sur MailShield</h1>

                    <p>Connectez-vous à votre espace personnel.</p>
                </div>

                @if (session('status'))
                    <div class="session-status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->has('email'))
                    <div class="field-error" style="margin-bottom: 18px;">
                        {{ $errors->first('email') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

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
                            autofocus
                            autocomplete="username"
                        >
                    </div>

                    <!-- PASSWORD -->
                    <div class="form-group">
                        <label for="password">Mot de passe</label>

                        <input
                            id="password"
                            class="form-control"
                            type="password"
                            name="password"
                            placeholder="Votre mot de passe"
                            required
                            autocomplete="current-password"
                        >

                        @if ($errors->has('password'))
                            <p class="field-error">
                                {{ $errors->first('password') }}
                            </p>
                        @endif
                    </div>

                    <!-- REMEMBER + FORGOT PASSWORD -->
                    <div class="remember-row">

                        <label class="remember-label" for="remember_me">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                            >
                            Se souvenir de moi
                        </label>

                        @if (Route::has('password.request'))
                            <a class="forgot-link"
                               href="{{ route('password.request') }}">
                                Mot de passe oublié ?
                            </a>
                        @endif

                    </div>

                    <!-- SUBMIT -->
                    <button type="submit" class="btn-login">
                        Se connecter →
                    </button>

                </form>

                <div class="register-text">
                    Vous n'avez pas encore de compte ?

                    <a href="{{ route('register') }}" class="register-link">
                        Créer un compte
                    </a>
                </div>

            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="login-footer">
        © {{ date('Y') }} MailShield. Tous droits réservés.
    </footer>

</body>
</html>
