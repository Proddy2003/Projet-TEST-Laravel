@extends('layout.app')

@section('content')
    <div class="container">
        <h1>Catalogue des Burgers</h1>

        <form class="d-flex mb-4" method="GET" action="{{ route('catalogue') }}">
            <input class="form-control me-2" type="search" name="search" placeholder="Rechercher un burger..." value="{{ request('search') }}">
            <button class="btn btn-outline-success" type="submit">Rechercher</button>
        </form>

        <div class="row">
            @forelse($burgers as $burger)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $burger->name }}</h5>
                            <p class="card-text">{{ $burger->description }}</p>
                            <p class="card-text fw-bold">{{ $burger->price }} €</p>
                        </div>
                    </div>
                </div>
            @empty
                <p>Aucun burger trouvé.</p>
            @endforelse
        </div>

        {{ $burgers->links() }}
    </div>
@endsection
