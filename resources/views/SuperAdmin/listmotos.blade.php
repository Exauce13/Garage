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
@forelse($motos as $moto)
        <tr>
        <td>{{$moto->marque}}</td>
        <td>{{$moto->annee}}</td>
        <td>{{$moto->immatriculation}}</td>
        <td>{{$moto->modele}}</td>
        <td>{{$moto->services}}</td>
        <td>{{ $moto->reparations }}</td>
    </tr>
          @empty
          <p>Aucune donnée</p>
          @endforelse
          </tbody>
          </table>
        
@endsection