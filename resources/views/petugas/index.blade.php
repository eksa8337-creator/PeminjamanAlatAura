@extends('petugas.layout')

@section('content')
	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif
<div class="container mt-5">
	<div class="alert alert-info">
		<h3>Selamat datang, Petugas!</h3>
		<p>Ini adalah halaman dashboard petugas.</p>
	</div>

	<div class="card mt-4">
		<div class="card-header bg-info text-white">
			Daftar Peminjaman Menunggu Persetujuan
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered">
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
							<td>{{ ucfirst($item->status) }}</td>
							<td>
								<form method="POST" action="{{ route('petugas.setujui', $item->id) }}" style="display:inline-block">
									@csrf
									<button class="btn btn-success btn-sm">Setujui</button>
								</form>
								<form method="POST" action="{{ route('petugas.tolak', $item->id) }}" style="display:inline-block">
									@csrf
									<button class="btn btn-danger btn-sm">Tolak</button>
								</form>
							</td>
						</tr>
						@empty
						<tr>
							<td colspan="6" class="text-center">Tidak ada peminjaman menunggu persetujuan.</td>
						</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
@endsection
