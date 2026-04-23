@extends('./garagetemplate/employelayout')
@section('content')
@if(session()->has('success'))
<p>{{ session()->get('success') }}</p>
@endif
<div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Nom</th>
              <th>Email</th>
              <th>Statut</th>
              <th>Actions</th>
@forelse($utilisateurs as $utilisateur)
        <tr>
        <td>{{$utilisateur->name}}</td>
        <td>{{$utilisateur->email}}</td>
        <td>{{$utilisateur->statut}}</td>
        <td>
        <form method="POST" action="" style="display:inline;">
    @method('post')
    @csrf
    <input type="hidden" name="id" value="{{ $utilisateur->id }}">
    
    <div class="d-inline-flex gap-2">
        <a href="{{ route('modifier',  $utilisateur->id) }}" class="btn btn-outline-primary">Modifier</a>
        <button type="submit" class="btn btn-outline-danger">Supprimer</button>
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