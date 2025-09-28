<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('motor')->orderByDesc('created_at')->paginate(10);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $motors = Motor::orderBy('name')->get();
        return view('sales.create', compact('motors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'motor_id' => ['required', 'exists:motors,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'sale_date' => ['required', 'date'],
        ]);

        $motor = Motor::findOrFail($data['motor_id']);
        if ($data['quantity'] > $motor->stock) {
            return back()
                ->withErrors(['quantity' => 'Jumlah melebihi stok tersedia ('.$motor->stock.').'])
                ->withInput();
        }

        $total = $motor->price * $data['quantity'];

        $sale = Sale::create([
            'motor_id' => $motor->id,
            'customer_name' => $data['customer_name'],
            'quantity' => $data['quantity'],
            'sale_date' => $data['sale_date'],
            'total_price' => $total,
        ]);

        $motor->decrement('stock', $data['quantity']);

        return redirect()->route('sales.index')->with('success', 'Penjualan berhasil ditambahkan');
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Penjualan berhasil dihapus');
    }
}


