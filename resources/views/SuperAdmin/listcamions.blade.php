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
@forelse($camions as $camion)
        <tr>
        <td>{{$camion->marque}}</td>
        <td>{{$camion->annee}}</td>
        <td>{{$camion->immatriculation}}</td>
        <td>{{$camion->modele}}</td>
        <td>{{$camion->services}}</td>
        <td>{{ $camion->reparations }}</td>
    </tr>
          @empty
          <p>Aucune donnée</p>
          @endforelse
          </tbody>
          </table>
        
@endsection