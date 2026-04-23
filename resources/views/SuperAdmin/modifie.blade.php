@extends('./garagetemplate/formstemplate')

@section('garage')
<div id="container">
    <h3>Editer</h3>

<form action="{{ route('formmodifier', $user->id) }}" method="POST">
    @csrf
    @method('put')
    <div class="form-group">
            <label for="name">Nom</label>
            <input type="text" id="name" class="form-control mt-1" name="nom" value="{{$user->name}}"/>
            <div>
                @error('nom')
                <p>{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" class="form-control mt-1" name="email" value="{{$user->email}}"/>
            <div>
                @error('email')
               <p>{{$message}}</p> 
                @enderror
            </div>
        </div>
        <div class="form-group mt-2">
    <select name="statut">
        <option value="#">Votre choix</option>
        <option value="employes">employes</option>
        <option value="superAdmin">superAdmin</option>
        <option value="users">user</option>
    </select>
    </div>
    <div class="form-actions">
    <button type="submit"  class="btn btn-warning btn-sm mt-2">Modifier</button>
    </div>
    
    </div>
</form>
@endsection