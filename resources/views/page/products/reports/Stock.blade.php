@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Tambah Transaksi Barang</h4>

    {{-- Pesan sukses atau error --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Form Tambah Transaksi --}}
    <form action="{{ route('transactions.store') }}" method="POST" class="card p-3 mb-4 shadow-sm">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="product_id" class="form-label">Produk</label>
                <select name="product_id" id="product_id" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label for="type" class="form-label">Jenis</label>
                <select name="type" id="type" class="form-select" required>
                    <option value="masuk">Masuk</option>
                    <option value="keluar">Keluar</option>
                </select>
            </div>

            <div class="col-md-2">
                <label for="quantity" class="form-label">Jumlah</label>
                <input type="number" name="quantity" id="quantity" class="form-control" min="1" required>
            </div>

            <div class="col-md-2">
                <label for="transaction_date" class="form-label">Tanggal</label>
                <input type="date" name="transaction_date" id="transaction_date" class="form-control" required>
            </div>

            <div class="col-md-3">
                <label for="notes" class="form-label">Catatan (opsional)</label>
                <input type="text" name="notes" id="notes" class="form-control" placeholder="Misal: stok opname">
            </div>

            <div class="col-md-12 text-end mt-3">
                <button type="submit" class="btn btn-success px-4">Simpan Transaksi</button>
            </div>
        </div>
    </form>

    {{-- Daftar Transaksi --}}
    <h5 class="mb-3">Daftar Transaksi Barang</h5>
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $transaction)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $transaction->transaction_date ?? '-' }}</td>
                            <td>{{ $transaction->product->name ?? '-' }}</td>
                            <td>{{ ucfirst($transaction->type) }}</td>
                            <td>{{ $transaction->quantity }}</td>
                            <td>
                                <span class="badge 
                                    @if($transaction->status == 'selesai') bg-success 
                                    @elseif($transaction->status == 'pending') bg-warning 
                                    @else bg-danger @endif">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td>{{ $transaction->notes ?? '-' }}</td>
                            <td>{{ $transaction->user->name ?? 'Admin' }}</td>
                            <td class="text-center">
                                @if($transaction->status == 'pending')
                                    <form action="{{ route('transactions.updateStatus', $transaction->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" name="status" value="selesai" class="btn btn-sm btn-success">Selesai</button>
                                    </form>
                                    <form action="{{ route('transactions.updateStatus', $transaction->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" name="status" value="batal" class="btn btn-sm btn-danger">Batal</button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
