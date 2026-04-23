@extends('./garagetemplate/employelayout')
@section('content')
<div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Marque</th>
              <th>Annee</th>
              <th>Immatriculation</th>
              <th>Modele</th>
              <th>Services</th>
              <th>Reparations</th>
@forelse($voitures as $voiture)
        <tr>
        <td>{{$voiture->marque}}</td>
        <td>{{$voiture->annee}}</td>
        <td>{{$voiture->immatriculation}}</td>
        <td>{{$voiture->modele}}</td>
        <td>{{$voiture->services}}</td>
        <td>{{ $voiture->reparations }}</td>
    </tr>
          @empty
          <p>Aucune donnée</p>
          @endforelse
          </tbody>
          </table>
        
@endsection