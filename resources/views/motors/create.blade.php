@extends('layouts.app')

@section('content')
<h2 class="heading">Tambah Motor</h2>

<div class="card">
    <form action="{{ route('motors.store') }}" method="POST">
        @csrf

        <div style="display:grid; gap:12px; grid-template-columns:1fr 1fr">
            <div>
                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>Merk</label>
                <input type="text" name="brand" value="{{ old('brand') }}" required>
                @error('brand')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>Harga</label>
                <input type="number" step="0.01" name="price" value="{{ old('price') }}" required>
                @error('price')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>Stok</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" required>
                @error('stock')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div style="grid-column:1/-1">
                <label>Deskripsi</label>
                <textarea name="description" rows="4">{{ old('description') }}</textarea>
                @error('description')<div class="muted">{{ $message }}</div>@enderror
            </div>
        </div>

        <div style="display:flex; gap:8px; margin-top:12px">
            <button class="btn" type="submit">Simpan</button>
            <a href="{{ route('motors.index') }}" class="btn secondary">Batal</a>
        </div>
    </form>
    </div>
@endsection


