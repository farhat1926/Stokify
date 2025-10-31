@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h4>Tambah Supplier</h4>

    <form action="{{ route('suppliers.store') }}" method="POST" class="mt-3">
        @csrf
        <div class="mb-3">
            <label>Nama Supplier</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="address" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
