<!-- resources/views/burgers/edit.blade.php -->
@extends('layout.app') <!-- si tu as un layout -->

@section('content')
    <div class="container mt-5">
        <h2 class="mb-4">Modifier le Burger</h2>

        <form action="{{ route('burgers.update', $burger->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nom du Burger</label>
                <input type="text" name="name" value="{{ $burger->name }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control">{{ $burger->description }}</textarea>
            </div>

            <div class="mb-3">
                <label>Prix</label>
                <input type="number" name="price" value="{{ $burger->price }}" step="0.01" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Quantité en stock</label>
                <input type="number" name="quantity" value="{{ $burger->quantity }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Image</label>
                <input type="file" name="image" class="form-control">
                @if($burger->image)
                    <img src="{{ asset('storage/'.$burger->image) }}" alt="Burger" width="150" class="mt-2">
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('burgers.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection
