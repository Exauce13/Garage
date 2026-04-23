@extends('./garagetemplate/accueillayout')

@section('page-content')
<div>
<ul class="nav justify-content-end">
  <li class="nav-item">
    <a  type="button" href="{{route('inscrit')}}" class="btn btn-warning">Inscription</a>
  </li>
  <li class="nav-item">
    <a type="button" href="{{route('conecte')}}" tabindex="-1" class="btn btn-success">Se connecter</a>
  </li>
</ul>
</div>
<div class="container-fluid">
    <!-- Header Section -->
    <header class="text-white text-center">
        <h1>Gérez et entretenez tous vos véhicules</h1>
        <p>Grâce à notre système de gestion avancé</p>
        <a href="#services" class="btn btn-warning">Gérer les véhicules</a>
    </header>
    
    <!-- Services Section -->
    <section id="services" class="py-5">
        <div class="container">
            <h2 class="text-center text-orange">NOS SERVICES</h2>
            <p class="text-center">Découvrez nos solutions pour optimiser la gestion de vos véhicules.</p>
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="card">
                        <img src="{{ asset('images/signal-2024-09-13-170230_010.jpeg') }}" class="card-img-top" height="198px" alt="">
                        <div class="card-body">
                            <h5 class="card-title">Suivi en temps réel</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <img src="{{ asset('images/signal-2024-09-13-170230_005.jpeg') }}" class="card-img-top" alt="">
                        <div class="card-body">
                            <h5 class="card-title">Planification automatique</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <img src="{{ asset('images/signal-2024-09-13-170230_008.jpeg') }}" class="card-img-top" height="175px" alt="">
                        <div class="card-body">
                            <h5 class="card-title">Gestion centralisée des réparations</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <img src="{{ asset('images/signal-2024-09-13-170230_006.jpeg') }}" class="card-img-top" alt="">
                        <div class="card-body">
                            <h5 class="card-title">Notifications intelligentes</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
    <div class="social-icons">
    <a href="https://www.facebook.com/votrepage" target="_blank">
        <i class="fa-brands fa-facebook"></i>
    </a>
    <a href="https://www.twitter.com/votreprofil" target="_blank">
        <i class="fa-brands fa-x-twitter"></i>
    </a>
    <a href="https://www.instagram.com/votreprofil" target="_blank">
        <i class="fa-brands fa-instagram"></i>
    </a>
    <a href="https://www.linkedin.com/in/votreprofil" target="_blank">
        <i class="fa-brands fa-linkedin"></i>
    </a>
</div>

        <p>&copy; 2025 UrbanDrive. Tous droits réservés.</p>
    </footer>
</div>
@endsection
