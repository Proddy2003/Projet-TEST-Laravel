<h2>Liste des commandes</h2>

<table border="1" width="100%" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Client</th>
        <th>Téléphone</th>
        <th>Statut</th>
    </tr>

    @foreach($commandes as $commande)

        <tr>
            <td>{{ $commande->id }}</td>
            <td>{{ $commande->client_nom }}</td>
            <td>{{ $commande->client_tel }}</td>
            <td>{{ $commande->statut }}</td>
        </tr>

    @endforeach

</table>
