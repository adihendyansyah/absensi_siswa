@extends('layout')

@section('content')
<div class="container">
    <h3>Absensi {{ $kelas->tingkat }} {{ $kelas->nama_kelas }} ({{ $tanggal }})</h3>
    <form action="{{ route('absensi.store') }}" method="POST">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($siswas as $s)
                    <tr>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->nis }}</td>
                        <td>
                            <select name="status[{{ $s->id }}]" class="form-select" required>
                                <option value="hadir">Hadir</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                                <option value="alpa">Alpa</option>
                            </select>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <button class="btn btn-success">Simpan Absensi</button>
    </form>
</div>
@endsection
