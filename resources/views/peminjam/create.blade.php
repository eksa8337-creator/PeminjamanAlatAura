@extends('peminjam.layout')

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-success text-white">
            Form Peminjaman Alat
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('peminjam.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="alat_id" class="form-label">Pilih Alat</label>
                    <select name="alat_id" id="alat_id" class="form-control" required>
                        <option value="">-- Pilih Alat --</option>
                        @foreach($alat as $a)
                            <option value="{{ $a->id }}">{{ $a->nama_alat }} (Stok: {{ $a->stok }})</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Pinjam</button>
            </form>
        </div>
    </div>
</div>
@endsection
