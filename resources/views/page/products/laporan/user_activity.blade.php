@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">📊 Laporan Aktivitas Pengguna</h4>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pengguna</th>
                <th>Aktivitas</th>
                <th>IP Address</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($activities as $activity)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $activity->user->name ?? '-' }}</td>
                    <td>{{ $activity->activity }}</td>
                    <td>{{ $activity->ip_address ?? '-' }}</td>
                    <td>{{ $activity->created_at->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada aktivitas pengguna.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $activities->links() }}
</div>
@endsection
