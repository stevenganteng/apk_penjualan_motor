@extends('layouts.app')

@section('content')
<div class="grid cols-3">
    <div class="card">
        <div class="muted">Jumlah Motor</div>
        <div class="heading">{{ $motorCount }}</div>
    </div>
    <div class="card">
        <div class="muted">Jumlah Penjualan</div>
        <div class="heading">{{ $salesCount }}</div>
    </div>
    <div class="card">
        <div class="muted">Total Pendapatan</div>
        <div class="heading">Rp {{ number_format($salesTotal, 0, ',', '.') }}</div>
    </div>
</div>
@endsection


