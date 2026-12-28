<x-layout>
    <x-slot:title>Inscription</x-slot:title>

    <h1>Inscription</h1>

    <form class="formulaire" method="POST" action="/register">
        @csrf

        <label for="name">Nom</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        @error('name')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="password">Mot de passe (8 caractères minimum)</label>
        <input type="password" id="password" name="password" required>
        @error('password')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>

        <button type="submit">S'inscrire</button>
    </form>

    <p>Déjà un compte ? <a href="/login">Connexion</a></p>
</x-layout>
