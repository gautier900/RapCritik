<x-layout>
    <x-slot:title>Modifier un album</x-slot:title>

    <h1>Modifier un album</h1>

    <form class="formulaire" method="POST" action="/albums/{{ $album->id }}">
        @csrf
        @method('PATCH')

        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre', $album->titre) }}" required>
        @error('titre')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="date_sortie">Date de sortie</label>
        <input type="date" id="date_sortie" name="date_sortie" value="{{ old('date_sortie', $album->date_sortie) }}" required>
        @error('date_sortie')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="artiste_id">Artiste</label>
        <select id="artiste_id" name="artiste_id" required>
            <option value="">Choisir</option>
            @foreach ($artistes as $artiste)
                <option value="{{ $artiste->id }}" @if (old('artiste_id', $album->artiste_id) == $artiste->id) selected @endif>{{ $artiste->nom }}</option>
            @endforeach
        </select>
        @error('artiste_id')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="genre_id">Genre</label>
        <select id="genre_id" name="genre_id" required>
            <option value="">Choisir</option>
            @foreach ($genres as $genre)
                <option value="{{ $genre->id }}" @if (old('genre_id', $album->genre_id) == $genre->id) selected @endif>{{ $genre->nom }}</option>
            @endforeach
        </select>
        @error('genre_id')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="pochette_url">Adresse web de la pochette (facultatif)</label>
        <input type="url" id="pochette_url" name="pochette_url" value="{{ old('pochette_url', $album->pochette_url) }}">
        @error('pochette_url')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="/admin">Annuler</a></p>
</x-layout>
