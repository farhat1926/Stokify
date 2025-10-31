@extends($layout)

@section('content')
<div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 600px; width: 100%;">
        <div class="card-body text-center p-5">
            {{-- Logo --}}
            @if(!empty($settings->logo))
                <img src="{{ asset('storage/' . $settings->logo) }}" 
                     alt="Logo" 
                     class="mb-4 rounded-circle shadow-sm border border-3 border-light"
                     width="120" height="120"
                     style="object-fit: cover;">
            @else
                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center shadow-sm mb-4" style="width:120px; height:120px;">
                    <i class="fas fa-cog fa-3x text-secondary"></i>
                </div>
            @endif

            {{-- Nama Aplikasi --}}
            <h3 class="fw-bold text-dark mb-1">{{ $settings->app_name ?? 'Belum Diset' }}</h3>
            <p class="text-muted mb-4">{{ $settings->description ?? '-' }}</p>

            {{-- Informasi Detail --}}
            <div class="text-start mx-auto" style="max-width: 400px;">
                <p class="mb-2"><strong class="text-dark"> Nama:</strong> {{ Auth::user()->name }}</p>
                <p class="mb-2"><strong class="text-dark"> Email:</strong> {{ Auth::user()->email }}</p>
                <p class="mb-2"><strong class="text-dark"> Telepon:</strong> {{ $settings->phone ?? '-' }}</p>
                <p class="mb-0"><strong class="text-dark"> Alamat:</strong> {{ $settings->address ?? '-' }}</p>
            </div>

            {{-- Tombol Edit --}}
            <a href="{{ route('settings.index') }}" 
               class="btn btn-primary mt-4 px-4 rounded-pill shadow-sm">
                <i class="fas fa-edit me-2"></i> Edit Pengaturan
            </a>
        </div>
    </div>
</div>
@endsection

