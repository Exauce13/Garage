@extends('./garagetemplate/layout')
@section('content')
<div class="container">
    <h1 class="my-4">Tableau de Bord - Employé</h1>
    <div class="row">
        <div class="col-md-6">
            <div class="card p-3">
                <h4>Réparations en cours</h4>
                <p>Liste des véhicules en réparation.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <h4>Clients récents</h4>
                <p>Liste des derniers clients ajoutés.</p>
            </div>
        </div>
    </div>
</div>
@endsection
