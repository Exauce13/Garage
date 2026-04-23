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
@forelse($voitures as $voiture)
        <tr>
        <td>{{$voiture->marque}}</td>
        <td>{{$voiture->annee}}</td>
        <td>{{$voiture->immatriculation}}</td>
        <td>{{$voiture->modele}}</td>
        <td>{{$voiture->services}}</td>
        <td>{{ $voiture->reparation }}</td>
        <td>
        <form method="POST" action="{{ route('repv', $voiture->id) }}" style="display:inline;">
    @method('post')
    @csrf
    <input type="hidden" name="id" value="{{ $voiture->id }}">
    <a href="{{ route('factures', $voiture->id) }}" class="btn btn-outline-primary">Factures</a>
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