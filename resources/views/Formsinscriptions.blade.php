@extends('./garagetemplate/formstemplate')

@section('garage')
<div id="container">
    <h3>Inscription</h3>
    <form action="{{route('inscription')}}" method="POST" class="form-product">
        @method('post')
        @csrf
        <div class="form-group">
            <label for="name">Nom</label>
            <input type="text" id="name" class="form-control mt-1" name="nom" value="{{old('nom')}}"/>
            <div>
                @error('nom')
                <p>{{$message}}</p>
                @enderror
            </div>
        </div>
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
            <input type="password" id="pass" class="form-control mt-1" name="password" value="{{old('password')}}"/><i class="fas fa-eye"></i> <br/>
            <label for="pass">Comfirmé le mot de passe</label>
            <input type="password" id="pass1" class="form-control mt-1" name="password" value="{{old('password')}}"/><i class="fas fa-eye"></i> <br/>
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
    <p>Déjà un compte?<a href="{{route('conecte')}}">Inscrivez vous</a></p>
</div>
<script>
        pass = document.getElementById('pass')
       pass1 = document.getElementById('pass1')
       i1 = document.querySelectorAll("i")[0]
       i2 = document.querySelectorAll("i")[1]

    if(pass.values != pass.values){
        alert("Les mots de passes inscrit ne sont pas comformes")
        event.preventDefault()
    }

    i1.addEventListener("click", ()=>{
        if(pass.type=="password"){
            pass.type="text"}

         else {
            pass.type="password"}
       
    })
    i2.addEventListener("click", ()=>{
        if(pass1.type=="password"){
            pass1.type="text"}

         else {
            pass1.type="password"}
       
    })


</script>
@endsection