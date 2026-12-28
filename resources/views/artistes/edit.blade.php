<x-layout>
    <x-slot:title>Modifier un artiste</x-slot:title>

    <h1>Modifier un artiste</h1>

    <form class="formulaire" method="POST" action="/artistes/{{ $artiste->id }}">
        @csrf
        @method('PATCH')

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="{{ old('nom', $artiste->nom) }}" required>
        @error('nom')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="ville">Ville (facultatif)</label>
        <input type="text" id="ville" name="ville" value="{{ old('ville', $artiste->ville) }}">
        @error('ville')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="bio">Biographie (facultatif)</label>
        <textarea id="bio" name="bio" rows="6">{{ old('bio', $artiste->bio) }}</textarea>
        @error('bio')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="photo_url">Adresse web de la photo (facultatif)</label>
        <input type="url" id="photo_url" name="photo_url" value="{{ old('photo_url', $artiste->photo_url) }}">
        @error('photo_url')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="/admin">Annuler</a></p>
</x-layout>
