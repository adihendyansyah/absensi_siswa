@extends('layout')

@section('content')
<div class="container">

    <h3>Rekap Absensi</h3>

    {{-- Form pilih kelas dan tanggal --}}
    <form method="GET" action="{{ route('absensi.rekap') }}" class="row g-3 mb-4">

        <div class="col-md-4">
            <label class="form-label">Pilih Kelas</label>
            <select name="kelas_id" class="form-select" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach($kelas as $k)
                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                    {{ $k->tingkat }} {{ $k->jurusan }} {{ $k->nama_kelas }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">&nbsp;</label>
            <button class="btn btn-primary w-100">Tampilkan</button>
        </div>
    </form>

    {{-- Jika data belum ada, jangan tampilkan tabel --}}
    @if(!isset($data))
    <p>Silakan pilih kelas dan tanggal untuk menampilkan rekap absensi.</p>
    @else

    <h5>Hasil Rekap</h5>

    @if($data->isEmpty())
    <div class="alert alert-warning">
        Tidak ada absensi untuk tanggal ini.
    </div>
    @else
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIS</th>
                <th>Status</th>
                <th>Edit</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $a)
            <tr>
                <td>{{ $a->siswa->nama }}</td>
                <td>{{ $a->siswa->nis }}</td>
                <td>{{ ucfirst($a->status) }}</td>
                <td>
                    <a href="{{ route('absensi.edit', $a->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    @endif

</div>
@endsection