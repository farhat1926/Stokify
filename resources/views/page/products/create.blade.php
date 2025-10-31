<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Produk | Stockify</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #c3f0ca, #8ed6ff);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .card {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      width: 100%;
      max-width: 550px;
      background: #fff;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
    }

    .card-header {
      background: linear-gradient(135deg, #1abc9c, #16a085);
      color: #fff;
      text-align: center;
      padding: 1.5rem;
    }

    .form-control, .form-select {
      border-radius: 10px;
      border: 1px solid #ccc;
      padding: 10px;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
      border-color: #1abc9c;
      box-shadow: 0 0 8px rgba(26, 188, 156, 0.4);
    }

    .btn-success {
      background: #1abc9c;
      border: none;
      border-radius: 10px;
      transition: background 0.3s ease;
      padding: 10px 25px;
    }

    .btn-success:hover {
      background: #16a085;
    }

    .btn-secondary {
      border-radius: 10px;
      padding: 10px 25px;
    }

    h3 {
      font-weight: 600;
      letter-spacing: 0.5px;
    }
  </style>
</head>

<body>
  <div class="card">
    <div class="card-header">
      <h3>Tambah Produk</h3>
    </div>
    <div class="card-body p-4">
      <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="name" class="form-control" placeholder="Masukkan nama produk" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="3" placeholder="Tuliskan deskripsi produk..."></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Kode (SKU)</label>
        <input type="text" name="sku" class="form-control" placeholder="Contoh: PRD12345" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga Beli</label>
        <input type="number" step="0.01" name="purchase_price" class="form-control" placeholder="Masukkan harga beli" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga Jual</label>
        <input type="number" step="0.01" name="selling_price" class="form-control" placeholder="Masukkan harga jual" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" class="form-control" placeholder="Jumlah stok tersedia" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stok Minimum</label>
        <input type="number" name="minimum_stock" class="form-control" placeholder="Minimal stok sebelum peringatan">
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Supplier</label>
        <select name="supplier_id" class="form-select" required>
            <option value="">-- Pilih Supplier --</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="form-label">Gambar Produk</label>
        <input type="file" name="image" class="form-control">
    </div>

    <div class="text-center">
        <button type="submit" class="btn btn-success me-2">💾 Simpan</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">↩️ Batal</a>
    </div>
</form>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
