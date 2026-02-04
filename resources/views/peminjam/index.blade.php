
@extends('peminjam.layout')

@section('content')
<div class="container mt-5">
	<div class="alert alert-success">
		<h3>Selamat datang, Peminjam!</h3>
		<p>Ini adalah halaman dashboard peminjam.</p>
	</div>
	<a href="{{ route('peminjam.create') }}" class="btn btn-success mt-3">Pinjam Alat</a>
</div>
@endsection
