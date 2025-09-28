<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $motorCount = Motor::count();
        $salesCount = Sale::count();
        $salesTotal = Sale::sum('total_price');

        return view('dashboard.index', compact('motorCount', 'salesCount', 'salesTotal'));
    }
}


