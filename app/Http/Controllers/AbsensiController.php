<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    // Tampilkan form pilih kelas
    public function index()
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('jurusan')->orderBy('nama_kelas')->get();
        return view('absensi.index', compact('kelas'));
    }

    // Tampilkan daftar siswa dari kelas yang dipilih (input absensi)
    public function show(Request $request)
    {
        $request->validate(['kelas_id' => 'required']);
        $kelas = Kelas::findOrFail($request->kelas_id);
        $siswas = Siswa::where('kelas_id', $kelas->id)->get();
        $tanggal = Carbon::now()->toDateString();

        // Ambil absensi lama jika sudah ada
        $absen = Absensi::where('tanggal', $tanggal)
            ->whereIn('siswa_id', $siswas->pluck('id'))
            ->get()
            ->keyBy('siswa_id'); // agar mudah dipanggil berdasarkan id siswa

        return view('absensi.show', compact('kelas', 'siswas', 'tanggal', 'absen'));
    }


    // Simpan absensi
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'status' => 'required|array',
        ]);

        foreach ($request->status as $siswa_id => $status) {
            Absensi::updateOrCreate(
                ['siswa_id' => $siswa_id, 'tanggal' => $request->tanggal],
                ['status' => $status]
            );
        }

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil disimpan.');
    }

    // =================================================================
    // =============== FUNGSI TAMBAHAN YANG DIMINTA =====================
    // =================================================================

    // (1) Menampilkan rekap absensi per kelas & tanggal
    public function rekap(Request $request)
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('jurusan')->orderBy('nama_kelas')->get();

        if (!$request->kelas_id || !$request->tanggal) {
            return view('absensi.rekap', compact('kelas'));
        }

        $data = Absensi::where('tanggal', $request->tanggal)
            ->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            })
            ->with('siswa')
            ->get();

        return view('absensi.rekap', compact('kelas', 'data'));
    }

    // (2) Form untuk edit absensi 1 siswa
    public function edit($id)
    {
        $absen = Absensi::with('siswa')->findOrFail($id);

        return view('absensi.edit', compact('absen'));
    }

    // (3) Update absensi setelah diedit
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required',
        ]);

        Absensi::where('id', $id)->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Absensi berhasil diperbarui!');
    }
}
