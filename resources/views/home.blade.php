@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="p-5 mb-4 bg-light rounded-3 text-center">
                <div class="container-fluid py-5">
                    <h1 class="display-5 fw-bold">Bienvenue au Sushi Restaurant</h1>
                    <p class="col-md-8 fs-4 mx-auto">Découvrez nos délicieux sushis, makis et plats japonais préparés avec des ingrédients frais.</p>
                    <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg" type="button">Voir le Menu</a>
                    <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary btn-lg" type="button">Réserver une Table</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
