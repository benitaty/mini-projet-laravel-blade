@extends('layouts.app')

@section('titre', 'Accueil')

@prepend('styles')
    <meta name="page-type" content="accueil">
@endprepend

@push('styles')
    <style>
        .service-item { border-left: 4px solid #2563eb; }
    </style>
@endpush

@section('contenu')
    <h1>Page d'Accueil</h1>

    <x-alert type="success">
        Bienvenue sur notre mini-projet Laravel avec layouts Blade !
    </x-alert>

    <h2>Nos offres phares</h2>
    @if(count($services) === 0)
        <p>Aucun service disponible pour le moment.</p>
    @else
        @each('partials.service-item', $services, 'service')
    @endif
@endsection

@section('sidebar')
    @parent
    <p><strong>Astuce :</strong> Visitez Services et Contact depuis la barre de navigation.</p>
@endsection

@push('scripts')
    <script>
        console.log('Page Accueil chargée');
    </script>
@endpush
