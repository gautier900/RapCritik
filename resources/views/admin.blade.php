<x-layout>
    <x-slot:title>Administration</x-slot:title>

    <h1>Administration du catalogue</h1>

    <h2>Artistes</h2>
    <p><a class="bouton" href="/artistes/create">Ajouter</a></p>
    <table>
        @foreach ($artistes as $artiste)
            <tr>
                <td><a href="/artistes/{{ $artiste->id }}">{{ $artiste->nom }}</a></td>
                <td>
                    <div class="actions">
                        <a class="bouton" href="/artistes/{{ $artiste->id }}/edit">Modifier</a>
                        <form method="POST" action="/artistes/{{ $artiste->id }}" onsubmit="return confirm('Supprimer cet artiste et tous ses albums ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </table>

    <h2>Albums</h2>
    <p><a class="bouton" href="/albums/create">Ajouter</a></p>
    <table>
        @foreach ($albums as $album)
            <tr>
                <td><a href="/albums/{{ $album->id }}">{{ $album->titre }}</a> ({{ $album->artiste->nom }})</td>
                <td>
                    <div class="actions">
                        <a class="bouton" href="/albums/{{ $album->id }}/edit">Modifier</a>
                        <form method="POST" action="/albums/{{ $album->id }}" onsubmit="return confirm('Supprimer cet album et ses critiques ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </table>

    <h2>Genres</h2>
    <p><a class="bouton" href="/genres/create">Ajouter</a></p>
    <table>
        @foreach ($genres as $genre)
            <tr>
                <td>{{ $genre->nom }}</td>
                <td>
                    <div class="actions">
                        <a class="bouton" href="/genres/{{ $genre->id }}/edit">Modifier</a>
                        <form method="POST" action="/genres/{{ $genre->id }}" onsubmit="return confirm('Supprimer ce genre et tous ses albums ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </table>
</x-layout>
