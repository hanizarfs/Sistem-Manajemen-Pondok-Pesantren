<?php

namespace App\Http\Controllers;

use App\Models\NilaiMataPelajaran;
use App\Models\Santri;
use App\Models\MataPelajaran;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class NilaiMataPelajaranController extends Controller
{
    /**
     * Tampilkan daftar nilai mata pelajaran.
     */
    public function index()
    {
        $nilaiMataPelajarans = NilaiMataPelajaran::with(['santri', 'mataPelajaran'])->paginate(10);
        return view('nilai_mata_pelajarans.index', compact('nilaiMataPelajarans'));
    }

    /**
     * Tampilkan form untuk membuat nilai mata pelajaran baru.
     */
    public function create()
    {
        $santris = Santri::all();
        $mataPelajarans = MataPelajaran::all();
        $tahunPelajarans = TahunPelajaran::all(); // Ambil data tahun pelajaran dari database

        return view('nilai_mata_pelajarans.create', compact('santris', 'mataPelajarans', 'tahunPelajarans'));
    }


    /**
     * Simpan nilai mata pelajaran baru.
     */
    public function store(Request $request)
    {


        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'mata_pelajaran_id' => 'required|exists:matapelajaran,id',
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajarans,id',
            'nilai' => 'required|numeric',
            'predikat' => 'required|string',
            'deskripsi' => 'required|string',
        ]);

        NilaiMataPelajaran::create([
            'santri_id' => $request->santri_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'tahun_pelajaran_id' => $request->tahun_pelajaran_id,
            'semester' => $request->semester,
            'nilai' => $request->nilai,
            'predikat' => $request->predikat,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('nilai_mata_pelajarans.index')
                         ->with('success', 'Nilai Mata Pelajaran berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail nilai mata pelajaran.
     */
    public function show($id)
    {
        $nilaiMataPelajaran = NilaiMataPelajaran::with(['santri', 'mataPelajaran'])->findOrFail($id);
        return view('nilai_mata_pelajarans.show', compact('nilaiMataPelajaran'));
    }

    /**
     * Tampilkan form untuk mengedit nilai mata pelajaran.
     */
    public function edit($id)
    {
        $nilaiMataPelajaran = NilaiMataPelajaran::findOrFail($id);
        $santris = Santri::all();
        $mataPelajarans = MataPelajaran::all();
        $tahunPelajarans = TahunPelajaran::all(); // Ambil data tahun pelajaran

        return view('nilai_mata_pelajarans.edit', compact('nilaiMataPelajaran', 'santris', 'mataPelajarans', 'tahunPelajarans'));
    }
    /**
     * Perbarui nilai mata pelajaran.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'mata_pelajaran_id' => 'required|exists:matapelajaran,id',
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajarans,id',
            'semester' => 'required|in:Ganjil,Genap',
            'nilai' => 'required|numeric',
            'predikat' => 'required|string',
            'deskripsi' => 'required|string',
        ]);

        $nilaiMataPelajaran = NilaiMataPelajaran::findOrFail($id);
        $nilaiMataPelajaran->update([
            'santri_id' => $request->santri_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'tahun_pelajaran_id' => $request->tahun_pelajaran_id,
            'semester' => $request->semester,
            'nilai' => $request->nilai,
            'predikat' => $request->predikat,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('nilai_mata_pelajarans.index')
                        ->with('success', 'Nilai Mata Pelajaran berhasil diperbarui.');
    }
    /**
     * Hapus nilai mata pelajaran.
     */
    public function destroy($id)
    {
        $nilaiMataPelajaran = NilaiMataPelajaran::findOrFail($id);
        $nilaiMataPelajaran->delete();

        return redirect()->route('nilai_mata_pelajarans.index')
                         ->with('success', 'Nilai Mata Pelajaran berhasil dihapus.');
    }
}
