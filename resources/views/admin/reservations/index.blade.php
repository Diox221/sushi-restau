@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Réservations</h1>
</div>

<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Date</th>
                <th>Personnes</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $reservation)
                <tr>
                    <td>{{ $reservation->id }}</td>
                    <td>{{ $reservation->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d/m/Y H:i') }}</td>
                    <td>{{ $reservation->guests }}</td>
                    <td><span class="badge bg-info">{{ $reservation->status }}</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-success">Confirmer</button>
                        <button class="btn btn-sm btn-outline-danger">Annuler</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
