@extends('layouts.gudang')


@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Dashboard</h4>

    {{-- Ringkasan Statistik --}}
    <div class="row text-center">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Barang Masuk Hari Ini</h6>
                    <h3 class="text-success fw-bold">{{ $barangMasuk }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Barang Keluar Hari Ini</h6>
                    <h3 class="text-danger fw-bold">{{ $barangKeluar }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Stok Menipis</h6>
                    <h3 class="text-warning fw-bold">{{ $stokMenipis->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Barang Stok Menipis --}}
    <div class="card mt-4">
        <div class="card-header bg-warning text-dark fw-bold">
            Barang dengan Stok Menipis
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokMenipis as $index => $product)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $product->name }}</td>
                            <td class="text-center text-danger fw-bold">{{ $product->stock }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Semua stok aman ✅</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
