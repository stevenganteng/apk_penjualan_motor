@extends('layouts.app')

@section('content')
<h2 class="heading">Edit Motor</h2>

<div class="card">
    <form action="{{ route('motors.update', $motor) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display:grid; gap:12px; grid-template-columns:1fr 1fr">
            <div>
                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name', $motor->name) }}" required>
            </div>
            <div>
                <label>Merk</label>
                <input type="text" name="brand" value="{{ old('brand', $motor->brand) }}" required>
            </div>
            <div>
                <label>Harga</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $motor->price) }}" required>
            </div>
            <div>
                <label>Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $motor->stock) }}" required>
            </div>
            <div style="grid-column:1/-1">
                <label>Deskripsi</label>
                <textarea name="description" rows="4">{{ old('description', $motor->description) }}</textarea>
            </div>
        </div>

        <div style="display:flex; gap:8px; margin-top:12px">
            <button class="btn" type="submit">Update</button>
            <a href="{{ route('motors.index') }}" class="btn secondary">Batal</a>
        </div>
    </form>
    </div>
@endsection


