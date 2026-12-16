@extends('layouts.app')

@section('titre', 'Nos Services')

@section('contenu')
    <h1>Nos Services</h1>

    <x-alert type="info">
        Découvrez nos prestations configurables.
    </x-alert>

    @include('partials.carte-service', ['titre' => 'Création Web', 'prix' => 150000])
    @include('partials.carte-service', ['titre' => 'Maintenance & Hébergement', 'prix' => 50000])

    @includeIf('partials.carte-service', ['titre' => 'Audit Technique', 'prix' => 75000])
    @includeWhen($estPromo ?? false, 'partials.carte-service', ['titre' => 'Pack Étudiant Promo', 'prix' => 25000])
@endsection

@push('scripts')
    <script>
        console.log('Page Services chargée');
    </script>
@endpush
