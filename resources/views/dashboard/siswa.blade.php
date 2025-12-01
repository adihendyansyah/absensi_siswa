@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Dashboard Siswa</h2>

    <div class="card p-3 shadow-sm text-center">
        <h4>Rekap Absensi Saya</h4>
        <a href="{{ route('rekap.siswa') }}" class="btn btn-primary">Lihat Rekap</a>
    </div>
</div>
@endsection