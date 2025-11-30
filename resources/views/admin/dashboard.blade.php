@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Commandes en cours</div>
            <div class="card-body">
                <h5 class="card-title">0</h5>
                <p class="card-text">Nouvelles commandes à traiter.</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Réservations</div>
            <div class="card-body">
                <h5 class="card-title">0</h5>
                <p class="card-text">Réservations pour aujourd'hui.</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-header">Stock Faible</div>
            <div class="card-body">
                <h5 class="card-title">0</h5>
                <p class="card-text">Produits en rupture de stock.</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-header">Chiffre d'affaires</div>
            <div class="card-body">
                <h5 class="card-title">0 €</h5>
                <p class="card-text">Total pour la journée.</p>
            </div>
        </div>
    </div>
</div>
@endsection
