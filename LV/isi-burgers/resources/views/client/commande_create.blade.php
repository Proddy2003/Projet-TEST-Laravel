@extends('layout.app')

@section('content')
    <h2 class="text-center">Passer une commande</h2>

    {{-- Message flash --}}
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('commande.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="client_nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Téléphone</label>
            <input type="text" name="client_tel" class="form-control" required>
        </div>

        <div class="container text-center">

            <h4 class="mb-4">Burgers à commander</h4>

            <div class="mx-auto" style="max-width:400px;">
                @foreach($burgers as $burger)
                    <div class="mb-3">
                        <label class="form-label d-block">
                            {{ $burger->name }} ({{ $burger->price }} €)
                        </label>
                        <input type="number"
                               class="form-control text-center"
                               name="burgers[{{ $burger->id }}]"
                               value="0"
                               min="0"
                               max="{{ $burger->quantity }}">
                    </div>
                @endforeach

                <button type="submit" class="btn btn-success mt-3 w-100">
                    Passer la commande
                </button>
            </div>

        </div><br><br>
    </form>



    {{-- Choix du paiement --}}
    <h4 class="text-center mt-4">Choisir un paiement</h4>

    <div class="text-center">

        <a href="{{ route('paiement.stripe',1) }}" class="btn btn-primary">
            Payer avec Stripe
        </a>

        <a href="{{ route('paiement.paypal',1) }}" class="btn btn-warning">
            Payer avec PayPal
        </a>



    </div><br><br><br>

@endsection
