@extends('./garagetemplate/layout')
@section('content')
<div class="table-responsive">
        <table class="table">
          <thead>
          <th>Marque</th>
              <th>Annee</th>
              <th>Immatriculation</th>
              <th>Modele</th>
              <th>Services</th>
              <th>Reparations</th>
              <th>Actions</th>
@forelse($motos as $moto)
        <tr>
        <td>{{$moto->marque}}</td>
        <td>{{$moto->annee}}</td>
        <td>{{$moto->immatriculation}}</td>
        <td>{{$moto->modele}}</td>
        <td>{{$moto->services}}</td>
        <td>{{ $moto->reparation }}</td>
        <td>
        <form method="POST" action="{{ route('reparationmoto', $moto->id) }}" style="display:inline;">
    @method('post')
    @csrf
    <input type="hidden" name="id" value="{{ $moto->id }}">
    <a href="{{ route('facture', $moto->id) }}" class="btn btn-outline-primary">Factures</a>
    
    <div class="d-inline-flex gap-2">
    <button type="submit" class="btn btn-success">Marquer comme réparée</button>
    </div>
</form>

        </td>
    </tr>
          @empty
          <p>Aucune donnée</p>
          @endforelse
          </tbody>
          </table>
        
@endsection