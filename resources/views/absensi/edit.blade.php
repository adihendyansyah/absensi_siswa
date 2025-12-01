@extends('layout')

@section('content')
<div class="container">

    <h3>Edit Absensi Siswa</h3>

    <div class="card mt-3">
        <div class="card-body">

            <p><strong>Nama:</strong> {{ $absen->siswa->nama }}</p>
            <p><strong>NIS:</strong> {{ $absen->siswa->nis }}</p>
            <p><strong>Tanggal:</strong> {{ $absen->tanggal }}</p>

            <form action="{{ route('absensi.update', $absen->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Status Absensi</label>
                    <select name="status" class="form-select" required>
                        <option value="hadir" {{ $absen->status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="izin"  {{ $absen->status == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ $absen->status == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="alpa"  {{ $absen->status == 'alpa' ? 'selected' : '' }}>Alpa</option>
                    </select>
                </div>

                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>

</div>
@endsection