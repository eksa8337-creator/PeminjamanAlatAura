@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        Log Aktivitas Alat
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Waktu</th>
                        <th>Nama Alat</th>
                        <th>User</th>
                        <th>Aksi</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logAktivitas as $log)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $log->created_at }}</td>
                            <td>{{ $log->alat->nama_alat ?? '-' }}</td>
                            <td>{{ $log->user->name ?? '-' }}</td>
                            <td>{{ ucfirst($log->aksi) }}</td>
                            <td>{{ $log->keterangan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada log aktivitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
