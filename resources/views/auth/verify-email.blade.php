
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <link rel="icon" href="{{ asset('logo/logo.png') }}">
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">

                <div class="mb-6 text-center">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-blue-100">
                        <img src="{{ asset('logo/logo.png') }}" width="70" height="40" alt="MailShield Logo" class="w-10 h-10">
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900">
                        Vérifiez votre adresse email
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-gray-600">
                        Merci de vous être inscrit sur MailShield !
                        Avant de commencer, veuillez vérifier votre adresse email
                        en cliquant sur le lien que nous venons de vous envoyer.
                    </p>

                    <p class="mt-3 text-sm text-gray-600">
                        Vous n'avez pas reçu l'email ?
                        Vous pouvez demander un nouvel envoi ci-dessous.
                    </p>
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
                        <div class="flex items-center gap-2">
                            <span>✓</span>
                            <span>
                                Un nouveau lien de vérification vient d'être envoyé
                                à l'adresse email associée à votre compte.
                            </span>
                        </div>
                    </div>
                @endif

                <div class="mt-6 flex flex-col gap-4">

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf

                        <button type="submit"
                                class="w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Renvoyer le lien de vérification
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2">
                            Se déconnecter
                        </button>
                    </form>

                </div>

                <p class="mt-8 text-center text-xs text-gray-500">
                    © {{ date('Y') }} MailShield. Tous droits réservés.
                </p>

            </div>
        </div>
    </body>
</html>
