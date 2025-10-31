@extends($layout)

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Pengaturan Aplikasi</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Nama User --}}
                <div class="mb-3">
                    <label class="form-label">Nama Pengguna</label>
                    <input type="text" class="form-control" 
                           value="{{ $user->name }}" readonly>
                </div>

                {{-- Email User --}}
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" 
                           value="{{ $user->email }}" readonly>
                </div>

                {{-- Nama Aplikasi --}}
                <div class="mb-3">
                    <label class="form-label">Nama Aplikasi</label>
                    <input type="text" name="app_name" class="form-control" 
                           value="{{ old('app_name', $settings->app_name ?? '') }}">
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $settings->description ?? '') }}</textarea>
                </div>

                {{-- Logo --}}
                <div class="mb-3">
                    <label class="form-label">Logo</label>
                    <input type="file" name="logo" class="form-control">
                    @if(!empty($settings->logo))
                        <img src="{{ asset('storage/' . $settings->logo) }}" alt="Logo" class="mt-2 rounded shadow-sm" width="100">
                    @endif
                </div>

                {{-- Nomor Telepon --}}
                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control" 
                           value="{{ old('phone', $settings->phone ?? '') }}">
                </div>

                {{-- Alamat --}}
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address', $settings->address ?? '') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">💾 Simpan Pengaturan</button>
            </form>
        </div>
    </div>
</div>
@endsection
