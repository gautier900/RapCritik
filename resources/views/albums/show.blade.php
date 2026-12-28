<x-layout>
    <x-slot:title>{{ $album->titre }}</x-slot:title>

    <div class="fiche">
        @if ($album->pochette_url)
            <img class="pochette" src="{{ $album->pochette_url }}" alt="Pochette de {{ $album->titre }}">
        @else
            <div class="pochette">{{ $album->titre }}</div>
        @endif

        <div class="infos">
            <h1>{{ $album->titre }}</h1>
            <p>Artiste : <a href="/artistes/{{ $album->artiste->id }}">{{ $album->artiste->nom }}</a></p>
            <p>Genre : {{ $album->genre->nom }}</p>
            <p>Sortie : {{ date('d/m/Y', strtotime($album->date_sortie)) }}</p>

            @if ($album->moyenne() !== null)
                <p>Moyenne : <span class="note">{{ $album->moyenne() }} / 5</span> (nombre de critiques : {{ count($album->reviews) }})</p>
            @else
                <p class="discret">Pas encore noté</p>
            @endif

            <div class="actions">
                @auth
                    <form method="POST" action="/albums/{{ $album->id }}/favoris">
                        @csrf
                        @if ($favori)
                            @method('DELETE')
                            <button type="submit">Retirer des favoris</button>
                        @else
                            <button type="submit">Ajouter aux favoris</button>
                        @endif
                    </form>
                @endauth

                @can('est-admin')
                    <a class="bouton" href="/albums/{{ $album->id }}/edit">Modifier l'album</a>
                    <form method="POST" action="/albums/{{ $album->id }}" onsubmit="return confirm('Supprimer cet album et ses critiques ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="danger">Supprimer l'album</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>

    <h2>Critiques</h2>

    @auth
        <p><a class="bouton" href="/albums/{{ $album->id }}/reviews/create">Écrire une critique</a></p>
    @endauth
    @guest
        <p><a href="/login">Connectez-vous</a> pour donner votre avis.</p>
    @endguest

    @foreach ($album->reviews as $review)
        <article class="critique">
            <h3>{{ $review->titre }} <span class="note">{{ $review->note }} / 5</span></h3>
            <p class="discret">Par {{ $review->user->name }}, le {{ $review->created_at->format('d/m/Y') }}</p>
            <p class="texte">{{ $review->contenu }}</p>

            @can('modifier-review', $review)
                <div class="actions">
                    <a class="bouton" href="/reviews/{{ $review->id }}/edit">Modifier</a>
                    <form method="POST" action="/reviews/{{ $review->id }}" onsubmit="return confirm('Supprimer cette critique ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="danger">Supprimer</button>
                    </form>
                </div>
            @endcan
        </article>
    @endforeach
</x-layout>
