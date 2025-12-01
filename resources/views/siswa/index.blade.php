@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Daftar Siswa</h2>

    <!-- Filter Kelas + Search -->
    <form method="GET" action="{{ route('siswa.index') }}" class="mb-3">
        <div class="row">
            <!-- Filter Kelas -->
            <div class="col-md-3">
                <select name="kelas_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Semua Kelas --</option>
                    @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->tingkat }} {{ $k->nama_kelas }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Search Nama -->
            <div class="col-md-4">
                <input type="text" name="search" class="form-control"
                    placeholder="Cari nama siswa..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit">Cari</button>
            </div>
        </div>
    </form>

    <a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">Tambah Siswa</a>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($siswa as $i => $s)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->kelas ? $s->kelas->tingkat . ' ' . $s->kelas->nama_kelas : '-' }}</td>
                <td>
                    <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus siswa ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada data siswa</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection