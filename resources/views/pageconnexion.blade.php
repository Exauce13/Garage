@extends('./garagetemplate/formstemplate')

@section('garage')
<div id="container">
    <h3>Connexion</h3>
    <form action="{{route('conecte')}}" method="POST" class="form-product">
        @method('post')
        @csrf
        <div class="form-group">

            <label for="email">Email</label>
            <input type="email" id="email" class="form-control mt-1" name="email" value="{{old('email')}}"/>
            <div>
                @error('email')
               <p>{{$message}}</p> 
                @enderror
            </div>
        </div>
        <div class="form-group">

            <label for="pass">Mot de passe</label>
            <input type="password" id="pass" class="form-control mt-1" name="password" value="{{old('password')}}"/>
            <div>
                @error('password')
                <p>{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="form-actions">
            <button  name="ok" type="submit" class="btn btn-warning btn-sm mt-2">Login</button>
        </div>
    </form>
    <p>Pas de compte?<a href="{{route('inscrit')}}">Inscrivez vous</a></p>
</div>
@endsection