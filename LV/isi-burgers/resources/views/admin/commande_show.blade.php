@extends('layout.app')

@section('content')
    <div class="container mt-4">

        <h2 class="mb-4">Détails de la commande #{{ $commande->id }}</h2>
        <p><strong>Client :</strong> {{ $commande->client_nom }}</p>
        <p><strong>Téléphone :</strong> {{ $commande->client_tel }}</p>

        <h4 class="mt-4">Burgers commandés :</h4>
        <ul class="list-group mb-4">
            @foreach($commande->details as $detail)
                <li class="list-group-item">
                    {{ $detail->burger->name }} - {{ $detail->quantite }} x {{ $detail->prix }} FCFA
                </li>
            @endforeach
        </ul>

        <form action="{{ route('admin.commandes.updateStatut', $commande->id) }}" method="POST">
            @csrf
            @method('PUT')
            <label for="statut" class="form-label">Statut</label>
            <select name="statut" id="statut" class="form-control mb-2">
                <option value="en_attente" {{ $commande->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                <option value="en_preparation" {{ $commande->statut == 'en_preparation' ? 'selected' : '' }}>En préparation</option>
                <option value="prete" {{ $commande->statut == 'prete' ? 'selected' : '' }}>Prête</option>
                <option value="payee" {{ $commande->statut == 'payee' ? 'selected' : '' }}>Payée</option>
            </select>
            <button type="submit" class="btn btn-success">Mettre à jour</button>
        </form>

    </div>
@endsection
