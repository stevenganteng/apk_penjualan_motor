@extends('layouts.app')

@section('content')
<div class="toolbar">
    <h2 class="heading" style="margin:0">Data Motor</h2>
    <a href="{{ route('motors.create') }}" class="btn">Tambah Motor</a>
    </div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Merk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($motors as $motor)
                <tr>
                    <td>{{ $motor->name }}</td>
                    <td>{{ $motor->brand }}</td>
                    <td>Rp {{ number_format($motor->price, 0, ',', '.') }}</td>
                    <td>{{ $motor->stock }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('motors.edit', $motor) }}" class="btn secondary">Edit</a>
                            <form action="{{ route('motors.destroy', $motor) }}" method="POST" onsubmit="return confirm('Hapus motor ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="background:#b91c1c">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Belum ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:12px">{{ $motors->links() }}</div>
@endsection


