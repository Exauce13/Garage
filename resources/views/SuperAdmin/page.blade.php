@extends('./garagetemplate/employelayout')
@section('content')
<div class="container">
    <h1 class="my-4">Tableau de Bord - Super Administrateur</h1>
    <div class="row">
        <div class="col-md-6">
            <div class="card p-3">
                <h4>Statistiques Globales</h4>
                <p>Nombre de clients, véhicules enregistrés, etc.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <h4>Gestion des Employés</h4>
                <p>Ajouter, modifier et gérer les employés.</p>
            </div>
        </div>
    </div>
</div>
@endsection
