@extends('layout.app')

@section('content')
    <div class="container mt-4">

        <h2 class="text-center mb-4">Liste des commandes</h2>

        <!-- Bouton PDF -->
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.commandes.pdf') }}" class="btn btn-danger">
                Exporter PDF
            </a>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Téléphone</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($commandes as $commande)
                <tr>
                    <td>{{ $commande->id }}</td>
                    <td>{{ $commande->client_nom }}</td>
                    <td>{{ $commande->client_tel }}</td>
                    <td>{{ $commande->statut }}</td>
                    <td>
                        <a href="{{ route('admin.commandes.show', $commande->id) }}" class="btn btn-info btn-sm">
                            Voir
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

    </div>
@endsection
