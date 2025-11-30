<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        return view('reservations.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'reservation_date' => 'required|date|after:now',
            'guests' => 'required|integer|min:1',
        ]);

        Reservation::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'reservation_date' => $request->reservation_date,
            'guests' => $request->guests,
            'status' => 'pending',
        ]);

        return redirect()->route('reservations.index')->with('success', 'Votre réservation a été enregistrée.');
    }
}
