<x-layout>
    <x-slot:title>Modifier un genre</x-slot:title>

    <h1>Modifier un genre</h1>

    <form class="formulaire" method="POST" action="/genres/{{ $genre->id }}">
        @csrf
        @method('PATCH')

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="{{ old('nom', $genre->nom) }}" required>
        @error('nom')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="/admin">Annuler</a></p>
</x-layout>
