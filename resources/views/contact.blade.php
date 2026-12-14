<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact – Élodie Durand</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
<main class="max-w-xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Me contacter</h1>

    @if (session('success'))
        <div class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
        @csrf

        <div style="position:absolute; left:-9999px;" aria-hidden="true">
            <label for="website">Ne pas remplir</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div>
            <label for="name" class="block font-medium">Nom</label>
            <input id="name" name="name" value="{{ old('name') }}" required
                   class="w-full rounded border p-2">
            @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block font-medium">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded border p-2">
            @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="message" class="block font-medium">Message</label>
            <textarea id="message" name="message" rows="6" required
                      class="w-full rounded border p-2">{{ old('message') }}</textarea>
            @error('message') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <button class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
            Envoyer
        </button>
    </form>
</main>
</body>
</html>