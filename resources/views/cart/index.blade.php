@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Votre Panier</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($cart))
        <div class="alert alert-info">Votre panier est vide.</div>
        <a href="{{ route('menu.index') }}" class="btn btn-primary">Retour au menu</a>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $details)
                        <tr>
                            <td>{{ $details['name'] }}</td>
                            <td>{{ number_format($details['price'], 2) }} €</td>
                            <td>{{ $details['quantity'] }}</td>
                            <td>{{ number_format($details['price'] * $details['quantity'], 2) }} €</td>
                            <td>
                                <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger btn-sm">Supprimer</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Total</td>
                        <td class="fw-bold">{{ number_format($total, 2) }} €</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3">
            <a href="{{ route('menu.index') }}" class="btn btn-secondary me-2">Continuer vos achats</a>
            <form action="{{ route('cart.checkout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">Valider la commande</button>
            </form>
        </div>
    @endif
</div>
@endsection
