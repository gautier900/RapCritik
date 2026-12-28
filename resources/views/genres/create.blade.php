<x-layout>
    <x-slot:title>Ajouter un genre</x-slot:title>

    <h1>Ajouter un genre</h1>

    <form class="formulaire" method="POST" action="/genres">
        @csrf

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
        @error('nom')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <button type="submit">Ajouter</button>
    </form>

    <p><a href="/admin">Annuler</a></p>
</x-layout>
