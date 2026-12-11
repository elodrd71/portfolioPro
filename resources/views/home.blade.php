@extends('layouts.app')

@section('content')
<section class="mx-auto max-w-5xl px-6 py-20">
    <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Développeuse web PHP / Laravel</p>
    <h1 class="mt-3 text-4xl font-bold text-slate-900 sm:text-5xl">Élodie Durand</h1>
    <p class="mt-5 max-w-2xl text-lg text-slate-600">
        Alternante en mastère, je développe des applications web en PHP / Laravel.
        Je recherche un poste dans une structure spécialisée dans le développement web, autour de Chalon-sur-Saône.
    </p>
    <div class="mt-8 flex gap-4">
        <a href="#projets" class="rounded-lg bg-sky-700 px-5 py-3 font-medium text-white hover:bg-sky-800">Voir mes projets</a>
        <a href="#contact" class="rounded-lg border border-slate-300 px-5 py-3 font-medium hover:bg-white">Me contacter</a>
    </div>
</section>

<section id="apropos" class="mx-auto max-w-5xl px-6 py-12">
    <h2 class="text-2xl font-bold text-slate-900">À propos</h2>
    <p class="mt-4 max-w-3xl text-slate-600">
        Je prépare un Mastère Manager en Architecture et Applications Logicielles des SI (CESI, 2026-2028) en alternance.
        Chez Hillebrand Gori, je développe et fais évoluer une application interne Laravel, avec des API sécurisées,
        une migration de Laravel 8 vers 12 et des exports Excel vers SharePoint.
    </p>
</section>

<section id="competences" class="mx-auto max-w-5xl px-6 py-12">
    <h2 class="text-2xl font-bold text-slate-900">Compétences</h2>
    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        @foreach ([
            'Back-end' => 'PHP, Laravel, API sécurisées, MySQL',
            'Front-end' => 'HTML, CSS, Tailwind CSS, JavaScript (notions)',
            'Outils' => 'Git / GitHub, Crystal Reports, DataTables',
            'Autres' => 'C# (notions), Excel, SharePoint',
        ] as $titre => $liste)
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h3 class="font-semibold text-slate-900">{{ $titre }}</h3>
                <p class="mt-1 text-slate-600">{{ $liste }}</p>
            </div>
        @endforeach
    </div>
</section>

<section id="projets" class="mx-auto max-w-5xl px-6 py-12">
    <h2 class="text-2xl font-bold text-slate-900">Projets</h2>
    <div class="mt-6 rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h3 class="text-lg font-semibold">Minda</h3>
        <p class="mt-2 text-slate-600">Application web autour de la santé mentale et du bien-être.</p>
        <p class="mt-2 text-sm text-slate-500">Laravel · MySQL · Tailwind CSS</p>
        <a href="#" class="mt-4 inline-block text-sm font-medium text-sky-700 hover:underline">Code sur GitHub (lien à ajouter)</a>
    </div>
</section>

<section id="contact" class="mx-auto max-w-5xl px-6 py-12">
    <h2 class="text-2xl font-bold text-slate-900">Contact</h2>
    <p class="mt-4 text-slate-600">
        <a href="mailto:durandelodie04@gmail.com" class="font-medium text-sky-700 hover:underline">durandelodie04@gmail.com</a>
    </p>
</section>
@endsection