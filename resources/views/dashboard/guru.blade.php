@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Dashboard Guru</h2>

    <div class="row">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm text-center">
                <h4>Kelas</h4>
                <a href="{{ route('kelas.index') }}" class="btn btn-primary">Kelola Kelas</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm text-center">
                <h4>Siswa</h4>
                <a href="{{ route('siswa.index') }}" class="btn btn-success">Kelola Siswa</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm text-center">
                <h4>Absensi</h4>
                <a href="{{ route('absensi.index') }}" class="btn btn-warning">Input Absensi</a>
            </div>
        </div>
    </div>
</div>
@endsection