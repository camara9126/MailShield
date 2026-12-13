
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer mon compte - MailShield</title>

    <link rel="icon" href="{{ asset('logo/logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-blue-700">MailShield</h1>
            <p class="text-gray-500 mt-2">Créer votre compte testeur</p>
        </div>

        <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-6">
            <p class="text-sm text-green-700">
                Votre invitation est valide.
            </p>
            <p class="text-sm text-gray-600 mt-1">
                Adresse e-mail : <strong>{{ $invitation->email }}</strong>
            </p>
        </div>

        <form method="POST"
              action="{{ route('invitation.register.store', $token) }}">

            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Nom complet
                </label>
                <input type="text" name="name"
                       value="{{ old('name') }}"
                       required
                       class="w-full border rounded-lg px-4 py-3">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Mot de passe
                </label>
                <input type="password" name="password"
                       required minlength="8"
                       class="w-full border rounded-lg px-4 py-3">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">
                    Confirmer le mot de passe
                </label>
                <input type="password" name="password_confirmation"
                       required
                       class="w-full border rounded-lg px-4 py-3">
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                Créer mon compte
            </button>

        </form>

        <p class="text-center text-xs text-gray-400 mt-6">
            MailShield — Protection de votre messagerie
        </p>

    </div>

</body>
</html>
