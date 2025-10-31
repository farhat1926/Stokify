@extends('layouts.supply')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">🚚 Dashboard Supply</h4>

    <div class="row">
        <!-- Barang Masuk -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">📦 Barang Masuk yang Perlu Diperiksa</h5>
                </div>
                <div class="card-body p-0">
                    @if($barangMasuk->isEmpty())
                        <p class="text-center py-3 mb-0">Tidak ada barang masuk yang pending.</p>
                    @else
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Produk</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($barangMasuk as $i => $item)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $item->product->name ?? '-' }}</td>
                                       <td>{{ \Carbon\Carbon::parse($item->transaction_date)->format('d M Y') }}</td>

                                        <td><span class="badge bg-warning text-dark">{{ ucfirst($item->status) }}</span></td>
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
                    <h5 class="mb-0">🚛 Barang Keluar yang Perlu Disiapkan</h5>
                </div>
                <div class="card-body p-0">
                    @if($barangKeluar->isEmpty())
                        <p class="text-center py-3 mb-0">Tidak ada barang keluar yang menunggu pengiriman.</p>
                    @else
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Produk</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($barangKeluar as $i => $item)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $item->product->name ?? '-' }}</td>
                                        <td>{{ $item->transaction_date->format('d M Y') }}</td>
                                        <td><span class="badge bg-secondary">{{ ucfirst($item->status) }}</span></td>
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
