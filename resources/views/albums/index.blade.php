<x-layout>
    <x-slot:title>Albums</x-slot:title>

    <h1>Tous les albums</h1>

    <div class="grille">
        @foreach ($albums as $album)
            <x-carte-album :album="$album" />
        @endforeach
    </div>
</x-layout>
