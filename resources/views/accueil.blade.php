<x-layout>
    <x-slot:title>Accueil</x-slot:title>

    <h1>Bienvenue sur RapCritik</h1>
    <p>Critiques et notes d'albums de rap français.</p>

    <h2>Dernières sorties</h2>
    <div class="grille">
        @foreach ($albums as $album)
            <x-carte-album :album="$album" />
        @endforeach
    </div>

    <p><a href="/albums">Voir tous les albums</a></p>
</x-layout>
