@extends('layouts.supply')

@section('title', 'Manajemen Stok')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">📦 Manajemen Stok</h4>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <!-- Barang Masuk -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Barang Masuk yang Perlu Dikonfirmasi</h5>
                </div>
                <div class="card-body p-0">
                    @if($barangMasuk->isEmpty())
                        <p class="text-center py-3 mb-0">Tidak ada barang masuk yang perlu dikonfirmasi.</p>
                    @else
                        <table class="table table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Produk</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($barangMasuk as $i => $item)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $item->product->name ?? '-' }}</td>
                                       <td>{{ \Carbon\Carbon::parse($item->transaction_date)->format('d M Y') }}</td>

                                        <td><span class="badge bg-warning text-dark">{{ ucfirst($item->status) }}</span></td>
                                        <td>
                                            <form action="{{ route('supply.stok.konfirmasiMasuk', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    Konfirmasi
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>

        <!-- Barang Keluar -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Barang Keluar yang Perlu Dikonfirmasi</h5>
                </div>
                <div class="card-body p-0">
                    @if($barangKeluar->isEmpty())
                        <p class="text-center py-3 mb-0">Tidak ada barang keluar yang perlu dikonfirmasi.</p>
                    @else
                        <table class="table table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Produk</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($barangKeluar as $i => $item)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $item->product->name ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->transaction_date)->format('d M Y') }}</td>

                                        <td><span class="badge bg-secondary">{{ ucfirst($item->status) }}</span></td>
                                        <td>
                                            <form action="{{ route('supply.stok.konfirmasiKeluar', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    Konfirmasi
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
