<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Burgers - ISI BURGER</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4 text-center">Gestion des Burgers</h2>

    <a href="{{ route('burgers.create') }}" class="btn btn-primary mb-3">Ajouter un nouveau burger</a>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Description</th>
            <th>Prix</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($burgers as $burger)
            <tr>
                <td>{{ $burger->id }}</td>
                <td>{{ $burger->name }}</td>
                <td>{{ $burger->description }}</td>
                <td>{{ $burger->price }} FCFA</td>
                <td>{{ $burger->quantity }}</td>
                <td>
                    <a href="{{ route('burgers.edit', $burger->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('burgers.destroy', $burger->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Archiver</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <a href="{{ route('home') }}" class="btn btn-secondary">Retour à la page principale</a>
</div>
</body>
</html>
