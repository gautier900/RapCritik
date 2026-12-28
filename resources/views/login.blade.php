<x-layout>
    <x-slot:title>Connexion</x-slot:title>

    <h1>Connexion</h1>

    <form class="formulaire" method="POST" action="/login">
        @csrf

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>
        @error('password')
            <p class="erreur">{{ $message }}</p>
        @enderror

        <button type="submit">Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="/register">Inscription</a></p>
</x-layout>
