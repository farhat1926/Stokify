@extends('layouts.main')

@section('content')
<div class="container py-4">

  {{-- Judul dan tombol tambah --}}
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-semibold text-success">📦 Daftar Produk</h3>
    <a href="{{ route('products.create') }}" class="btn btn-success shadow-sm px-4">
      <i class="fas fa-plus me-2"></i> Tambah Produk
    </a>
  </div>

  {{-- Notifikasi sukses --}}
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  {{-- Kartu utama --}}
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-body p-4">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-success text-center">
            <tr>
              <th>No</th>
              <th>Gambar</th>
              <th>Produk</th>
              <th>Deskripsi</th>
              <th>Kode</th>
              <th>Harga Jual</th>
              <th>Stok</th>
              <th>Kategori</th>
              <th>Supplier</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($products as $product)
              <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">
                  @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Gambar {{ $product->name }}" width="60" height="60" class="rounded shadow-sm">
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td>{{ $product->name }}</td>
                <td>{{ Str::limit($product->description, 50) }}</td>
                <td class="text-center"><span class="badge bg-secondary">{{ $product->sku }}</span></td>
                <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                <td class="text-center">
                  @if($product->stock <= $product->minimum_stock)
                    <span class="badge bg-danger">Menipis ({{ $product->stock }})</span>
                  @else
                    {{ $product->stock }}
                  @endif
                </td>
                <td>{{ $product->category->name ?? '-' }}</td>
                <td>{{ $product->supplier->name ?? '-' }}</td>
                <td class="text-center">
                  <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary me-1">
                    <i class="fas fa-edit"></i>
                  </a>
                  <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(event)">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="10" class="text-center text-muted py-4">Belum ada data produk.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@section('header')
<div class="row mb-2">
  <div class="col-sm-6">
    <h1>Product</h1>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="#">Beranda</a></li>
      <li class="breadcrumb-item active">Product</li>
    </ol>
  </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete(event) {
  event.preventDefault();
  if (confirm("Apakah Anda yakin ingin menghapus produk ini?")) {
    event.target.submit();
  }
}
</script>
@endsection
