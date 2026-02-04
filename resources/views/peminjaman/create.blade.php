@extends('layouts.dashboard')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Form Peminjaman Alat</div>
            <div class="card-body">
                <form action="{{ route('dashboard.peminjaman.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="alat_id" class="form-label">Pilih Alat</label>
                        <select name="alat_id" id="alat_id" class="form-select @error('alat_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Alat --</option>
                            @foreach($alat as $a)
                                <option value="{{ $a->id }}" {{ old('alat_id') == $a->id ? 'selected' : '' }}>{{ $a->nama_alat }} (Stok: {{ $a->stok }})</option>
                            @endforeach
                        </select>
                        @error('alat_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Pinjam</button>
                    <a href="{{ route('dashboard.peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
