@extends('layouts.app')

@section('titre', 'Connexion')

@section('contenu')
<h1>Connexion</h1>

<x-alert type="info">
    Page de connexion du mini-projet Laravel Blade.
</x-alert>

<form method="POST" action="#">
    @csrf
    <div>
        <label for="email">Adresse e-mail</label>
        <input id="email" type="email" name="email" required>
    </div>
    <div>
        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required>
    </div>
    <button type="submit">Se connecter</button>
</form>
@endsection