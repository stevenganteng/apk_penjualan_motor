@extends('layouts.app')

@section('content')
<div class="toolbar">
    <h2 class="heading" style="margin:0">Data Penjualan</h2>
    <a href="{{ route('sales.create') }}" class="btn">Tambah Penjualan</a>
    </div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Motor</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sales as $sale)
                <tr>
                    <td>{{ $sale->sale_date->format('d/m/Y') }}</td>
                    <td>{{ $sale->customer_name }}</td>
                    <td>{{ $sale->motor->name }}</td>
                    <td>{{ $sale->quantity }}</td>
                    <td>Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('sales.destroy', $sale) }}" method="POST" onsubmit="return confirm('Hapus penjualan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background:#b91c1c">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:12px">{{ $sales->links() }}</div>
@endsection


