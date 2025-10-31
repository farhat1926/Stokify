@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Dashboard</h3>

    {{-- 🔹 Ringkasan Data --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-bg-primary shadow-sm">
                <div class="card-body text-center">
                    <h5>Jumlah Produk</h5>
                    <h2>{{ $totalProducts }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success shadow-sm">
                <div class="card-body text-center">
                    <h5>Transaksi Masuk (30 Hari)</h5>
                    <h2>{{ $incomingCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-danger shadow-sm">
                <div class="card-body text-center">
                    <h5>Transaksi Keluar (30 Hari)</h5>
                    <h2>{{ $outgoingCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-secondary shadow-sm">
                <div class="card-body text-center">
                    <h5>Pengguna Terdaftar</h5>
                    <h2>{{ $totalUsers }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- 🔹 Grafik Stok Barang --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Grafik Stok Barang</h5>
        </div>
        <div class="card-body">
            <canvas id="stockChart" height="100"></canvas>
        </div>
    </div>

    {{-- 🔹 Aktivitas Pengguna Terbaru --}}
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Aktivitas Pengguna Terbaru</h5>
        </div>
        <div class="card-body">
            @if($latestUsers->count() > 0)
                <ul class="list-group">
                    @foreach($latestUsers as $user)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>
                                <strong>{{ $user->name }}</strong> ({{ $user->email }})
                            </span>
                            <span class="text-muted">{{ $user->created_at->diffForHumans() }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted mb-0">Belum ada aktivitas pengguna.</p>
            @endif
        </div>
    </div>
</div>

{{-- 🔹 Script Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('stockChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($productNames) !!},
            datasets: [{
                label: 'Jumlah Stok',
                data: {!! json_encode($productStocks) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection
