<x-layout>
    <x-slot:title>{{ $artiste->nom }}</x-slot:title>

    <div class="fiche">
        @if ($artiste->photo_url)
            <img class="pochette" src="{{ $artiste->photo_url }}" alt="Photo de {{ $artiste->nom }}">
        @endif

        <div class="infos">
            <h1>{{ $artiste->nom }}</h1>
            @if ($artiste->ville)
                <p>Ville : {{ $artiste->ville }}</p>
            @endif
            <p class="texte">{{ $artiste->bio }}</p>

            @can('est-admin')
                <a class="bouton" href="/artistes/{{ $artiste->id }}/edit">Modifier l'artiste</a>
            @endcan
        </div>
    </div>

    <h2>Albums</h2>
    @if ($artiste->albums->isEmpty())
        <p>Aucun album pour l'instant.</p>
    @endif

    <div class="grille">
        @foreach ($artiste->albums as $album)
            <x-carte-album :album="$album" />
        @endforeach
    </div>
</x-layout>
