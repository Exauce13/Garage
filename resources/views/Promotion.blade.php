



@if($utilisateur->statut === "employes")
    <p> Félicitation {{ $utilisateur->name }} vous avez été promu en tant qu'employes de notre Garage.Accédez à votre page de travail via ce lien: <a href="{{ route('employespageaccueil') }}">PageEmployé</a></p>
@elseif($utilisateur->name  === 'superAdmin')
    <p>Félicitations {{$utilisateur->name }} vous avez été promu en tant qu'admin de notre Garage.Accédez à votre page de travail via ce lien: <a href="{{ route('adminpageaccueil') }}">PageAdmin</a></p>
@else
    <p>Vous êtes un utilisateur</p>
@endif