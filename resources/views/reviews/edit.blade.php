<x-layout>
    <x-slot:title>Modifier ma critique</x-slot:title>

    <h1>Modifier ma critique</h1>

    <form class="formulaire" method="POST" action="/reviews/{{ $review->id }}">
        @csrf
        @method('PATCH')

        <label for="note">Note</label>
        <select id="note" name="note" required>
            <option value="">Choisir</option>
            @for ($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" @if (old('note', $review->note) == $i) selected @endif>{{ $i }} / 5</option>
            @endfor
        </select>
        @error('note')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre', $review->titre) }}" required>
        @error('titre')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="contenu">Contenu</label>
        <textarea id="contenu" name="contenu" rows="6" required>{{ old('contenu', $review->contenu) }}</textarea>
        @error('contenu')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="/albums/{{ $review->album_id }}">Annuler</a></p>
</x-layout>
