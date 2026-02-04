@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Data Alat</h4>
    <a href="{{ route('dashboard.alat.create') }}" class="btn btn-primary">Tambah Alat</a>
</div>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Alat</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($alat as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_alat }}</td>
            <td>{{ $item->stok }}</td>
            <td>
                <span class="badge bg-{{ $item->status == 'tersedia' ? 'success' : 'warning' }}">
                    {{ ucfirst($item->status) }}
                </span>
            </td>
            <td>
                <a href="{{ route('dashboard.alat.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('dashboard.alat.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Tidak ada data alat.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
