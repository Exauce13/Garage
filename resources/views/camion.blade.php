@extends('./garagetemplate/page1template')

@section('home')
<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.html" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary"><i class="fa fa-car me-3"></i>Bienvenue {{Auth::user()->name}} sur vos dernières réparations </h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="{{ route('home') }}" class="nav-item nav-link active">Home</a>
                <a href="{{ route ('repe') }}" class="nav-item nav-link">Services</a>
                
            </div>
        </div>
    </nav>
    <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Marque</th>
              <th>Année</th>
              <th>Immatriculation</th>
              <th>Modele</th>
              <th>Services</th>
              <th>Action</th>
@forelse($mesreparations as $moto)
        {{--< href="/accueil/{{$voiture->id}}" class="list-group-item">{{$voiture->Nom}}</>
         <li class="list-group-item">{{$voiture->matriculation}}</li>--}}
        <tr>
        <td>{{$moto->marque}}</td>
        <td>{{$moto->annee}}</td>
        <td>{{$moto->immatriculation}}</td>
        <td>{{$moto->modele}}</td>
        <td>{{$moto->services}}</td>
        <td>
            <form method="POST" action="" style="display:inline;">
                @method('post')
                @csrf
                    <input type="hidden" name="id" value="{{$moto->id}}">
                    <button type="submit" class="btn btn-outline-danger">Supprimer</button>
                </form>
        </td>
    </tr>
          @empty
          <p>Aucune donnée</p>
          @endforelse
          </tbody>
</table>
</div>
@endsection