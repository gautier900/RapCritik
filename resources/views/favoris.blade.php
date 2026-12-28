<x-layout>
    <x-slot:title>Mes favoris</x-slot:title>

    <h1>Mes favoris</h1>

    @if ($albums->isEmpty())
        <p>Aucun favori pour l'instant. <a href="/albums">Parcourir les albums</a></p>
    @endif

    <div class="grille">
        @foreach ($albums as $album)
            <x-carte-album :album="$album" />
        @endforeach
    </div>
</x-layout>
