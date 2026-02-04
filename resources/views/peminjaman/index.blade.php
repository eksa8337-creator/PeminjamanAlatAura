@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Data Peminjaman</h4>
    <a href="{{ route('dashboard.peminjaman.create') }}" class="btn btn-primary">Tambah Peminjaman</a>
</div>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Peminjam</th>
            <th>Nama Alat</th>
            <th>Tanggal Pinjam</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjaman as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->user->name ?? '-' }}</td>
            <td>{{ $item->alat->nama_alat ?? '-' }}</td>
            <td>{{ $item->tanggal_pinjam }}</td>
            <td>
                <span class="badge bg-{{ $item->status == 'dipinjam' ? 'warning' : 'success' }}">
                    {{ ucfirst($item->status) }}
                </span>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Tidak ada data peminjaman.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
