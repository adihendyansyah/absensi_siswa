@extends('layout')

@section('content')
<div class="container">
    <h3>Pilih Kelas untuk Absensi</h3>
    <form action="{{ route('absensi.show') }}" method="POST">
        @csrf
        <select name="kelas_id" class="form-select" required>
            <option value="">-- Pilih Kelas --</option>
            @foreach($kelas as $k)
                <option value="{{ $k->id }}">{{ $k->tingkat }} {{ $k->nama_kelas }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary mt-2">Lanjut</button>
    </form>
</div>
@endsection