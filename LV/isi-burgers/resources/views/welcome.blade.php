@extends('layout.app')

@section('content')

    {{-- Message flash --}}
    @if(session('success'))
        <div class="alert alert-success text-center mt-3">
            {{ session('success') }}
        </div>
    @endif

    <!-- Carousel full width -->
    <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('build/assets/image/img.png') }}" class="d-block w-100" style="height:400px; object-fit:cover;" alt="Photo">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('build/assets/image/img.png') }}" class="d-block w-100" style="height:400px; object-fit:cover;" alt="Photo">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('build/assets/image/img.png') }}" class="d-block w-100" style="height:400px; object-fit:cover;" alt="Photo">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Section Burgers (dans container pour alignement) -->
    <div class="container mt-5">
        <h2 class="text-center mb-4">Nos Burgers 🍔</h2>
        <div class="row">
            @forelse($burgers as $burger)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        {{-- Image avec fallback --}}
                        <img src="{{ $burger->image ? asset('storage/'.$burger->image) : asset('images/default-burger.png') }}"
                             class="card-img-top" style="height:200px; object-fit:cover;" alt="{{ $burger->name }}">

                        <div class="card-body text-center">
                            <h5>{{ $burger->name }}</h5>
                            <p>{{ $burger->description ?? 'Aucune description disponible' }}</p>
                            <p class="fw-bold text-danger">{{ $burger->price }} €</p>
                            <a href="{{ route('burger.show', $burger->id) }}" class="btn btn-warning">Voir détails</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Aucun burger disponible pour le moment.</p>
            @endforelse
        </div>
    </div><br><br>

@endsection
