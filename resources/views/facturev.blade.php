@extends('./garagetemplate/layout')

@section('content')
<div class="container">
    <h2 class="mb-4">Nouvelle Facture</h2>
    <form action="{{ route('factv', $voiture->id) }}" method="POST">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="numero_facture" class="form-label">Numéro de facture</label>
            <input type="text" class="form-control" id="numero_facture" name="numero_facture" required>
        </div>

        <div class="mb-3">
            <label for="type_vehicule" class="form-label">Type de véhicule</label>
            <select class="form-control" id="type_vehicule" name="type_vehicule" required>
                <option value="Moto">Moto</option>
                <option value="Voiture">Voiture</option>
                <option value="Camion">Camion</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="immatriculation" class="form-label">Immatriculation</label>
            <input type="text" class="form-control" id="immatriculation" name="immatriculation" value="{{ $voiture->immatriculation}}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Réparations effectuées</label><input type="text" class="form-control" name="reparations" value="{{ $voiture->services }}" required>
        </div>
        <div class="mb-3">
            <label for="total" class="form-label">Montant Total (€)</label>
            <input type="text" class="form-control" id="total" name="montant_totale" required/>
        </div>

        <button type="submit" class="btn btn-success">Enregistrer Facture</button>
    </form>
</div>
@endsection