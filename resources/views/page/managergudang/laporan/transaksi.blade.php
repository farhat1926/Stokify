@extends('layouts.gudang')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">📊 Laporan Barang Masuk & Keluar</h4>

    <form method="GET" class="row mb-4">
        <div class="col-md-3">
            <label>Jenis</label>
            <select name="type" class="form-control">
                <option value="">Semua</option>
                <option value="masuk" {{ request('type') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                <option value="keluar" {{ request('type') == 'keluar' ? 'selected' : '' }}>Keluar</option>
            </select>
        </div>
        <div class="col-md-3">
            <label>Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Jenis</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $t->product->name ?? '-' }}</td>
                    <td>{{ $t->product->category->name ?? '-' }}</td>
                    <td>{{ $t->transaction_date }}</td>
                    <td>{{ $t->quantity }}</td>
                    <td>{{ ucfirst($t->type) }}</td>
                    <td>{{ $t->user->name ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
