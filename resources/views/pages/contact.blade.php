@extends('layouts.app')

@section('titre', 'Contact')

@section('contenu')
    <h1>Contactez-nous</h1>
    <p>Email : contact@miniprojet-laravel.local</p>

    <form method="POST" action="#">
        @csrf
        <div>
            <label for="nom">Nom</label>
            <input id="nom" type="text" name="nom" required>
        </div>
        <div>
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="4" required></textarea>
        </div>
        <button type="submit">Envoyer</button>
    </form>
@endsection

@push('scripts')
    <script>
        document.querySelector('form')?.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Message prêt à être traité côté serveur !');
        });
    </script>
@endpush