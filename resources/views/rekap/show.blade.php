@extends('layout')

@section('content')
<div class="container">
    <h3>Rekap Absensi {{ $kelas->tingkat }} {{ $kelas->nama_kelas }}</h3>

    <p>
        @if($from || $to)
            Periode:
            {{ $from ? \Carbon\Carbon::parse($from)->format('d-m-Y') : 'Mulai' }}
            —
            {{ $to ? \Carbon\Carbon::parse($to)->format('d-m-Y') : 'Sekarang' }}
        @else
            Periode: <strong>Semua waktu</strong>
        @endif
    </p>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nama Siswa</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekap as $r)
                <tr>
                    <td>{{ $r->siswa->nama }}</td>
                    <td>{{ $r->hadir }}</td>
                    <td>{{ $r->izin }}</td>
                    <td>{{ $r->sakit }}</td>
                    <td>{{ $r->alpa }}</td>
                </tr>
            @endforeach

            @if($rekap->isEmpty())
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data absensi pada periode ini.</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection