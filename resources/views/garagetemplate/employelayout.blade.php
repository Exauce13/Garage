<!-- resources/views/layout.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garage - Tableau de Bord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('garagecss/admincss.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js" integrity="sha512-L0Shl7nXXzIlBSUUPpxrokqq4ojqgZFQczTYlGjzONGTDAcLremjwaWv5A+EDLnxhQzY5xUZPWLOLqYRkY0Cbw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Garage</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                <a href="{{ route('home') }}" class="nav-item nav-link active">Home</a>
                @if(auth()->user()->statut == 'superAdmin')
                    <li class="nav-item"><a class="nav-link" href="{{ route('adminpageaccueil') }}">Tableau de Bord</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('clients') }}">Clients</a></li>
                @endif
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Véhicules</a>
                    <div class="dropdown-menu fade-up m-0">
                        <a href="{{ route('motos') }}" class="dropdown-item">Motos</a>
                        <a href="{{ route('voitures') }}" class="dropdown-item">Voitures</a>
                        <a href="{{ route('camions') }}" class="dropdown-item">Camions</a>
                    </div>
                </div>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Réparations</a>
                    <div class="dropdown-menu fade-up m-0">
                        <a href="{{ route('chart') }}" class="dropdown-item">GrapheMotos</a>
                        <a href="{{ route('char') }}" class="dropdown-item">Voitures</a>
                        <a href="{{ route('charts') }}" class="dropdown-item">Camions</a>
                    </div>
                </div>
                @if(auth()->user()->statut == 'superAdmin')
                    <li class="nav-item"><a class="nav-link" href="#">Factures</a></li>
                @endif
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>