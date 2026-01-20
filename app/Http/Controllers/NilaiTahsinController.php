<?php

namespace App\Http\Controllers;

use App\Models\NilaiTahsin;
use App\Models\Santri;
use Illuminate\Http\Request;

class NilaiTahsinController extends Controller
{
    /**
     * Tampilkan daftar nilai tahsin.
     */
    public function index()
    {
        $nilaiTahsin = NilaiTahsin::with('santri')->paginate(10);
        return view('nilai_tahsin.index', compact('nilaiTahsin'));
    }

    /**
     * Tampilkan form untuk menambahkan nilai tahsin baru.
     */
    public function create()
    {
        $santris = Santri::all();
        return view('nilai_tahsin.create', compact('santris'));
    }

    /**
     * Simpan nilai tahsin baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string',
            'keterangan' => 'nullable|string',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        NilaiTahsin::create($request->all());

        return redirect()->route('nilai_tahsin.index')
                         ->with('success', 'Nilai Tahsin berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail nilai tahsin.
     */
    public function show($id)
    {
        $nilaiTahsin = NilaiTahsin::with('santri')->findOrFail($id);
        return view('nilai_tahsin.show', compact('nilaiTahsin'));
    }

    /**
     * Tampilkan form untuk mengedit nilai tahsin.
     */
    public function edit($id)
    {
        $nilaiTahsin = NilaiTahsin::findOrFail($id);
        $santris = Santri::all();
        return view('nilai_tahsin.edit', compact('nilaiTahsin', 'santris'));
    }

    /**
     * Perbarui nilai tahsin.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string',
            'keterangan' => 'nullable|string',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        $nilaiTahsin = NilaiTahsin::findOrFail($id);
        $nilaiTahsin->update($request->all());

        return redirect()->route('nilai_tahsin.index')
                         ->with('success', 'Nilai Tahsin berhasil diperbarui.');
    }

    /**
     * Hapus nilai tahsin.
     */
    public function destroy($id)
    {
        $nilaiTahsin = NilaiTahsin::findOrFail($id);
        $nilaiTahsin->delete();

        return redirect()->route('nilai_tahsin.index')
                         ->with('success', 'Nilai Tahsin berhasil dihapus.');
    }
}
