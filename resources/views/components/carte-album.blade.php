@props(['album'])

<a class="carte" href="/albums/{{ $album->id }}">
    @if ($album->pochette_url)
        <img class="pochette" src="{{ $album->pochette_url }}" alt="Pochette de {{ $album->titre }}">
    @else
        <div class="pochette">{{ $album->titre }}</div>
    @endif

    <strong>{{ $album->titre }}</strong>
    <span>{{ $album->artiste->nom }}</span>

    @if ($album->moyenne() !== null)
        <span class="note">{{ $album->moyenne() }} / 5</span>
    @else
        <span class="discret">Pas encore noté</span>
    @endif
</a>
