@extends('layout.app')

@section('content')

    <div class="container mt-5">

        <h2 class="text-center mb-5">Statistiques 📊</h2>

        <div class="row text-center mb-5">

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h4>{{ $totalCommandes }}</h4>
                        <p>Commandes</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h4>{{ number_format($chiffreAffaire,2) }} FCFA</h4>
                        <p>Chiffre d'affaires</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h4>{{ number_format($panierMoyen,2) }} FCFA</h4>
                        <p>Panier moyen</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">

            <div class="col-md-6">
                <h4 class="text-center">Ventes par mois</h4>
                <canvas id="ventesChart"></canvas>
            </div>

            <div class="col-md-6">
                <h4 class="text-center">Burgers les plus vendus</h4>
                <canvas id="burgerChart"></canvas>
            </div>

        </div>

    </div>

    <script>

        let ventesLabels = [
            @foreach($ventesParMois as $v)
                "{{ $v->mois }}",
            @endforeach
        ];

        let ventesData = [
            @foreach($ventesParMois as $v)
                {{ $v->total }},
            @endforeach
        ];

        new Chart(document.getElementById('ventesChart'), {
            type: 'bar',
            data: {
                labels: ventesLabels,
                datasets: [{
                    label: 'Chiffre d\'affaires',
                    data: ventesData,
                    backgroundColor: 'rgba(75,192,192,0.5)'
                }]
            }
        });

        let burgerLabels = [
            @foreach($topBurgers as $b)
                "{{ $b->name }}",
            @endforeach
        ];

        let burgerData = [
            @foreach($topBurgers as $b)
                {{ $b->total }},
            @endforeach
        ];

        new Chart(document.getElementById('burgerChart'), {
            type: 'pie',
            data: {
                labels: burgerLabels,
                datasets: [{
                    data: burgerData
                }]
            }
        });

    </script>

    <table class="table table-bordered mt-3">
        <tr>
            <th>Mois</th>
            <th>Chiffre d'affaire</th>
        </tr>

        @foreach($ventesParMois as $v)

            <tr>
                <td>{{ $v->mois }}</td>
                <td>{{ $v->total }} FCFA</td>
            </tr>

        @endforeach

    </table>


    <table class="table table-bordered mt-3">
        <tr>
            <th>Burger</th>
            <th>Quantité vendue</th>
        </tr>

        @foreach($topBurgers as $b)

            <tr>
                <td>{{ $b->name }}</td>
                <td>{{ $b->total }}</td>
            </tr>

        @endforeach

    </table><br><br><br>
@endsection
