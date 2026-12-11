<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Élodie Durand – Développeuse web PHP / Laravel')</title>
    <meta name="description" content="Portfolio d'Élodie Durand, développeuse web PHP / Laravel, Chalon-sur-Saône.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <header class="sticky top-0 z-10 border-b border-slate-200 bg-white/90 backdrop-blur">
        <nav class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
            <a href="/" class="text-lg font-bold text-slate-900">Élodie Durand</a>
            <ul class="flex gap-6 text-sm font-medium">
                <li><a href="#apropos" class="hover:text-sky-700">À propos</a></li>
                <li><a href="#competences" class="hover:text-sky-700">Compétences</a></li>
                <li><a href="#projets" class="hover:text-sky-700">Projets</a></li>
                <li><a href="#contact" class="hover:text-sky-700">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 py-6 text-center text-sm text-slate-500">
        © {{ date('Y') }} Élodie Durand
    </footer>
</body>
</html>