@extends($layout)

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Pengaturan Aplikasi</h4>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Nama Aplikasi --}}
                <div class="mb-3">
                    <label for="app_name" class="form-label">Nama Aplikasi</label>
                    <input type="text" class="form-control" id="app_name" name="app_name"
                        value="{{ old('app_name', $settings->app_name ?? '') }}" required>
                </div>

                {{-- Logo --}}
                <div class="mb-3">
                    <label for="logo" class="form-label">Logo Aplikasi</label>
                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*">

                    @if(!empty($settings->logo))
                        <div class="mt-2">
                            <p>Logo Saat Ini:</p>
                            <img src="{{ asset('storage/' . $settings->logo) }}" alt="Logo Aplikasi" width="120" class="rounded shadow">
                        </div>
                    @endif
                </div>

                {{-- Deskripsi Aplikasi --}}
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi Singkat</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $settings->description ?? '') }}</textarea>
                </div>

                {{-- Tombol Simpan --}}
                <button type="submit" class="btn btn-primary">💾 Simpan Pengaturan</button>
            </form>
        </div>
    </div>
</div>
@endsection
