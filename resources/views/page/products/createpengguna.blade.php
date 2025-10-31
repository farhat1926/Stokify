@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Tambah Pengguna Baru</h4>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('users.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control" required>
            <option value="Admin">Admin</option>
            <option value="Pengelola Gudang">Pengelola Gudang</option>
            <option value="Supply">Supply</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

        </div>
    </div>
</div>
@endsection
