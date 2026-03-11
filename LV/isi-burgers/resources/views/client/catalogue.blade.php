<div class="container mt-5">
    <h2 class="text-center mb-4">Nos Burgers 🍔</h2>

    <div class="row">
        @foreach($burgers as $burger)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    @if($burger->image)
                        <img src="{{ asset('storage/'.$burger->image) }}"
                             class="card-img-top" style="height:200px; object-fit:cover;">
                    @else
                        <img src="{{ asset('images/default-burger.png') }}"
                             class="card-img-top" style="height:200px; object-fit:cover;">
                    @endif
                    <div class="card-body text-center">
                        <h5>{{ $burger->name }}</h5>
                        <p>{{ $burger->description }}</p>
                        <p class="fw-bold text-danger">{{ $burger->price }} FCFA</p>
                        <a href="{{ route('burger.show', $burger->id) }}" class="btn btn-warning">
                            Voir détails
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
