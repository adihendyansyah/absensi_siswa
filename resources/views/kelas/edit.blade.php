@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Edit Data Kelas</h2>
    <form action="{{ route('kelas.update', $kela->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Tingkat</label>
            <input type="text" name="tingkat" class="form-control" value="{{ $kela->tingkat }}" required>
        </div>
        <div class="mb-3">
            <label>Jurusan</label>
            <input type="text" name="jurusan" class="form-control" value="{{ $kela->jurusan }}" required>
        </div>
        <div class="mb-3">
            <label>Nama Kelas</label>
            <input type="text" name="nama_kelas" class="form-control" value="{{ $kela->nama_kelas }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection