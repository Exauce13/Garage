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
@forelse($camions as $camion)
        <tr>
        <td>{{$camion->marque}}</td>
        <td>{{$camion->annee}}</td>
        <td>{{$camion->immatriculation}}</td>
        <td>{{$camion->modele}}</td>
        <td>{{$camion->services}}</td>
        <td>{{ $camion->reparation }}</td>
        <td>
        <form method="POST" action="{{ route('repc', $camion->id) }}" style="display:inline;">
    @method('post')
    @csrf
    <input type="hidden" name="id" value="{{ $camion->id }}">
    <a href="{{ route('facturec', $camion->id) }}" class="btn btn-outline-primary">Factures</a>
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