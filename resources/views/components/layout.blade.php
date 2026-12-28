<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'RapCritik' }} - RapCritik</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="navbar">
        <a class="logo" href="/">RapCritik</a>

        <div class="liens">
            <a href="/">Accueil</a>
            <a href="/albums">Albums</a>

            @auth
                <a href="/favoris">Mes favoris</a>
                @can('est-admin')
                    <a href="/admin">Admin</a>
                @endcan
                <span class="utilisateur">Connecté : {{ Auth::user()->name }}</span>
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit">Déconnexion</button>
                </form>
            @endauth

            @guest
                <a href="/login">Connexion</a>
                <a href="/register">Inscription</a>
            @endguest
        </div>
    </nav>

    <main>
        @if (session('succes'))
            <p class="succes">{{ session('succes') }}</p>
        @endif

        {{ $slot }}
    </main>

    <footer>
        <p>RapCritik - Projet Laravel BUT3 S5</p>
    </footer>
</body>
</html>
