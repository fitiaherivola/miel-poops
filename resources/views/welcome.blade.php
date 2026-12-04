<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Miel Poops — Gestion d'exploitations apicoles</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:700,800|hanken-grotesk:400,500,600&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-forest font-sans text-white antialiased">
        <main class="mx-auto flex min-h-screen max-w-5xl flex-col justify-center px-6 py-16">
            <x-application-logo class="h-16 w-16 text-miel" />
            <h1 class="mt-6 font-display text-6xl font-extrabold tracking-tight sm:text-8xl">Miel Poops</h1>
            <p class="mt-4 max-w-2xl text-lg text-miel-clair">Suivez vos ruchers, ruches, colonies, campagnes, stocks et finances. Chaque exploitation ne voit que ses propres données.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-miel px-6 py-3 font-semibold text-propolis hover:bg-miel-clair">Ouvrir le tableau de bord</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg bg-miel px-6 py-3 font-semibold text-propolis hover:bg-miel-clair">Se connecter</a>
                    <a href="{{ route('register') }}" class="rounded-lg border border-white/40 px-6 py-3 font-semibold hover:bg-white/10">Créer un compte</a>
                @endauth
            </div>
        </main>
    </body>
</html>
