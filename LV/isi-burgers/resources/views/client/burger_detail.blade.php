@extends('layout.app')

@section('content')
    <div class="container py-5">
        {{-- Fil d'Ariane (Breadcrumb) pour la navigation --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('catalogue') }}">Catalogue</a></li>
                <li class="breadcrumb-item active">{{ $burger->name }}</li>
            </ol>
        </nav>

        <div class="row align-items-center g-5">
            <div class="col-md-6 text-center">
                <img src="{{ $burger->image ? asset('storage/' . $burger->image) : asset('images/default-burger.png') }}"
                     alt="{{ $burger->name }}"
                     class="img-fluid rounded shadow-lg"
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>

            <div class="col-md-6">
                <h2 class="display-5 fw-bold">{{ $burger->name }}</h2>
                <hr>

                <p class="lead text-muted">
                    {{ $burger->description ?? 'Pas de description pour ce délicieux burger.' }}
                </p>

                <div class="bg-light p-4 rounded-3 mb-4">
                    <h3 class="text-danger fw-bold mb-0">{{ number_format($burger->price, 2) }} FCFA</h3>
                    <small class="text-muted">Prix unitaire TTC</small>
                </div>

                {{-- GESTION DU STOCK ET BOUTON COMMANDER --}}
                <div class="mb-3">
                    <strong>Disponibilité :</strong>
                    @if($burger->quantity > 0)
                        <span class="badge bg-success">{{ $burger->quantity }} en stock</span>
                    @else
                        <span class="badge bg-danger">Rupture de stock</span>
                    @endif
                </div>

                @if($burger->quantity > 0)
                    {{-- On passe l'ID du burger dans l'URL pour faciliter la commande --}}
                    <a href="{{ route('commande.create', ['burger_id' => $burger->id]) }}" class="btn btn-warning btn-lg w-100 shadow-sm">
                        <i class="bi bi-cart-plus"></i> Passer à la commande
                    </a>
                @else
                    <button class="btn btn-secondary btn-lg w-100" disabled>
                        <i class="bi bi-x-circle"></i> Actuellement indisponible
                    </button>
                @endif

                <a href="{{ route('catalogue') }}" class="btn btn-outline-secondary mt-3">
                    <i class="bi bi-arrow-left"></i> Retour au catalogue
                </a>
            </div>
        </div>
    </div>
@endsection
