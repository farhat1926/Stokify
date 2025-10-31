@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Daftar Pengguna</h4>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            {{-- Tombol Tambah User --}}
            <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Tambah Pengguna</a>

            {{-- Tabel Daftar User --}}
            <table class="table table-bordered table-striped align-middle">
    <thead class="table-primary">
        <tr class="text-center">
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Tanggal Dibuat</th>
            <th>Aksi</th> {{-- kolom baru --}}
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td class="text-center">
                    <span class="badge 
                        @if($user->role == 'Admin') bg-danger
                        @elseif($user->role == 'Pengelola Gudang') bg-warning
                        @else bg-success @endif">
                        {{ $user->role }}
                    </span>
                </td>
                <td class="text-center">{{ $user->created_at->format('d M Y H:i') }}</td>

                {{-- Tombol hapus --}}
                <td class="text-center">
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">Belum ada pengguna.</td>
            </tr>
        @endforelse
    </tbody>
</table>

        </div>
    </div>
</div>
@endsection
