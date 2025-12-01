@extends('layout')

@section('content')
<div class="container">
    <h3>Pilih Kelas untuk Rekap Absensi</h3>
    <form action="{{ route('rekap.show') }}" method="POST" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-4">
            <label class="form-label">Kelas</label>
            <select name="kelas_id" class="form-select" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}">{{ $k->tingkat }} {{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Dari</label>
            <input type="date" name="from" class="form-control" />
        </div>

        <div class="col-md-3">
            <label class="form-label">Sampai</label>
            <input type="date" name="to" class="form-control" />
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Lihat Rekap</button>
        </div>
    </form>
</div>
@endsection