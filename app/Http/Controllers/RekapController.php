<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    public function index()
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('jurusan')->orderBy('nama_kelas')->get();
        return view('rekap.index', compact('kelas'));
    }

    public function show(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'from' => 'nullable|date',
            'to' => 'nullable|date',
        ]);

        $kelas = Kelas::findOrFail($request->kelas_id);

        // tanggal filter (nullable)
        $from = $request->input('from');
        $to = $request->input('to');

        $query = Absensi::with('siswa')
            ->whereHas('siswa', function ($q) use ($kelas) {
                $q->where('kelas_id', $kelas->id);
            });

        if ($from) {
            $query->whereDate('tanggal', '>=', $from);
        }
        if ($to) {
            $query->whereDate('tanggal', '<=', $to);
        }

        // Hitung rekap per siswa
        $rekap = $query->selectRaw('siswa_id,
                SUM(status = "hadir") as hadir,
                SUM(status = "izin") as izin,
                SUM(status = "sakit") as sakit,
                SUM(status = "alpa") as alpa')
            ->groupBy('siswa_id')
            ->get();

        return view('rekap.show', compact('kelas', 'rekap', 'from', 'to'));
    }

}
