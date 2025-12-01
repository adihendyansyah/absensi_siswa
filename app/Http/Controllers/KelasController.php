<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Tampilkan daftar semua kelas.
     */
    public function index()
    {
        $kelas = Kelas::orderBy('tingkat')
            ->orderBy('jurusan')
            ->orderBy('nama_kelas')
            ->get();

        return view('kelas.index', compact('kelas'));
    }

    /**
     * Tampilkan form tambah kelas.
     */
    public function create()
    {
        return view('kelas.create');
    }

    /**
     * Simpan data kelas baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tingkat' => 'required',
            'jurusan' => 'required',
            'nama_kelas' => 'required',
        ]);

        Kelas::create([
            'tingkat' => $request->tingkat,
            'jurusan' => $request->jurusan,
            'nama_kelas' => $request->nama_kelas,
        ]);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit data kelas.
     */
    public function edit(Kelas $kela)
    {
        return view('kelas.edit', compact('kela'));
    }

    /**
     * Update data kelas yang sudah ada.
     */
    public function update(Request $request, Kelas $kela)
    {
        $request->validate([
            'tingkat' => 'required',
            'jurusan' => 'required',
            'nama_kelas' => 'required',
        ]);

        $kela->update([
            'tingkat' => $request->tingkat,
            'jurusan' => $request->jurusan,
            'nama_kelas' => $request->nama_kelas,
        ]);

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    /**
     * Hapus kelas dari database.
     */
    public function destroy(Kelas $kela)
    {
        $kela->delete();

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
