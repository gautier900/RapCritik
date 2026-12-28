<x-layout>
    <x-slot:title>Écrire une critique</x-slot:title>

    <h1>Écrire une critique</h1>

    <form class="formulaire" method="POST" action="/albums/{{ $album->id }}/reviews">
        @csrf

        <label for="note">Note</label>
        <select id="note" name="note" required>
            <option value="">Choisir</option>
            @for ($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" @if (old('note') == $i) selected @endif>{{ $i }} / 5</option>
            @endfor
        </select>
        @error('note')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre') }}" required>
        @error('titre')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="contenu">Contenu</label>
        <textarea id="contenu" name="contenu" rows="6" required>{{ old('contenu') }}</textarea>
        @error('contenu')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <button type="submit">Publier</button>
    </form>

    <p><a href="/albums/{{ $album->id }}">Annuler</a></p>
</x-layout>
