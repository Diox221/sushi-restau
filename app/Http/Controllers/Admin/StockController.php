<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StockMovement;

class StockController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with('product')->latest()->get();
        return view('admin.stock.index', compact('movements'));
    }
}
