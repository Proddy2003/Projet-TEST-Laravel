<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">🍔 ISI BURGER</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarScroll">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item me-4">
                    <a class="nav-link fw-semibold" href="{{ route('catalogue') }}">Catalogue</a>
                </li>

                <li class="nav-item dropdown me-4">
                    <a class="nav-link dropdown-toggle fw-semibold" href="#" data-bs-toggle="dropdown">
                        Administration
                    </a>

                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('burgers.index') }}">Gestion Burgers</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.commandes.index') }}">Gestion Commandes</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.statistiques') }}">Statistiques</a></li>
                    </ul>

                </li>
            </ul>

            {{-- Search --}}
            <form class="d-flex mx-auto" style="width: 350px;" method="GET" action="{{ route('catalogue') }}">
                <input class="form-control me-2" type="search" name="search" placeholder="Rechercher un burger..." value="{{ request('search') }}">
                <button class="btn btn-outline-success" type="submit">Rechercher</button>
            </form>

            {{-- Notifications --}}
            @auth
                <div class="dropdown ms-3">

                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        🔔
                        <span class="badge bg-danger">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                    </a>

                    <ul class="dropdown-menu">

                        @forelse(auth()->user()->unreadNotifications as $notification)

                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('admin.commandes.show', $notification->data['commande_id']) }}">

                                    Nouvelle commande de
                                    {{ $notification->data['client'] }}

                                </a>
                            </li>

                        @empty

                            <li class="dropdown-item">
                                Aucune notification
                            </li>

                        @endforelse

                    </ul>

                </div>
            @endauth

        </div>
    </div>
</nav>
