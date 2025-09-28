@extends('layouts.app')

@section('content')
<h2 class="heading">Tambah Penjualan</h2>

<div class="card">
    <form action="{{ route('sales.store') }}" method="POST">
        @csrf

        <div style="display:grid; gap:12px; grid-template-columns:1fr 1fr">
            <div>
                <label>Motor</label>
                <select name="motor_id" required>
                    <option value="">Pilih motor</option>
                    @foreach ($motors as $motor)
                        <option value="{{ $motor->id }}" @selected(old('motor_id')==$motor->id)>
                            {{ $motor->name }} - Stok: {{ $motor->stock }}
                        </option>
                    @endforeach
                </select>
                @error('motor_id')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>Pelanggan</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required>
                @error('customer_name')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>Jumlah</label>
                <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required>
                @error('quantity')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>Tanggal</label>
                <input type="date" name="sale_date" value="{{ old('sale_date', now()->toDateString()) }}" required>
                @error('sale_date')<div class="muted">{{ $message }}</div>@enderror
            </div>
        </div>

        <div style="display:flex; gap:8px; margin-top:12px">
            <button class="btn" type="submit">Simpan</button>
            <a href="{{ route('sales.index') }}" class="btn secondary">Batal</a>
        </div>
    </form>
    </div>
@endsection


