@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Pengembalian Alat</h4>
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
            <th>Aksi</th>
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
                <span class="badge bg-warning">Dipinjam</span>
            </td>
            <td>
                <form action="{{ route('dashboard.pengembalian.kembalikan', $item->id) }}" method="POST" onsubmit="return confirm('Kembalikan alat ini?')">
                    @csrf
                    <button class="btn btn-success btn-sm" type="submit">Kembalikan</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Tidak ada alat yang sedang dipinjam.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
