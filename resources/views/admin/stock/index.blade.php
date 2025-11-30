@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Mouvements de Stock</h1>
</div>

<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Type</th>
                <th>Raison</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movements as $movement)
                <tr>
                    <td>{{ $movement->id }}</td>
                    <td>{{ $movement->product->name }}</td>
                    <td>{{ $movement->quantity }}</td>
                    <td>
                        <span class="badge bg-{{ $movement->type === 'in' ? 'success' : 'danger' }}">
                            {{ $movement->type === 'in' ? 'Entrée' : 'Sortie' }}
                        </span>
                    </td>
                    <td>{{ $movement->reason }}</td>
                    <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
