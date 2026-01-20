<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use Illuminate\Http\Request;

class SuratMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil data surat masuk dengan pagination
        $suratMasuk = SuratMasuk::paginate(10);
        return view('suratmasuk.index', compact('suratMasuk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Menampilkan form create data surat masuk
        return view('suratmasuk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nomor_surat' => 'required|unique:surat_masuk,nomor_surat',
            'tanggal_surat' => 'required|date',
            'pengirim' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'file_surat' => 'required|mimes:pdf,jpg,jpeg,png|max:2048', // Validasi file
        ]);

        // Menyimpan file surat yang diupload
        if ($request->hasFile('file_surat')) {
            $filePath = $request->file('file_surat')->store('surat_masuk', 'public');
        }

        // Membuat data surat masuk baru
        SuratMasuk::create([
            'nomor_surat' => $request->nomor_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'tanggal_masuk' => $request->tanggal_masuk,
            'pengirim' => $request->pengirim,
            'perihal' => $request->perihal,
            'file_surat' => $filePath ?? null,  // Jika ada file, simpan path file
        ]);

        return redirect()->route('suratmasuk.index')
                         ->with('success', 'Surat Masuk created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Menampilkan detail surat masuk
        $suratMasuk = SuratMasuk::findOrFail($id);
        return view('suratmasuk.show', compact('suratMasuk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Menampilkan form edit data surat masuk
        $suratMasuk = SuratMasuk::findOrFail($id);
        return view('suratmasuk.edit', compact('suratMasuk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nomor_surat' => 'required|unique:surat_masuk,nomor_surat,' . $id,
            'tanggal_surat' => 'required|date',
            'tanggal_masuk' => 'required|date',
            'pengirim' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'file_surat' => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048', // Validasi file jika ada
        ]);

        // Menemukan surat masuk berdasarkan id
        $suratMasuk = SuratMasuk::findOrFail($id);

        // Cek apakah ada file yang diupload
        if ($request->hasFile('file_surat')) {
            // Hapus file lama jika ada
            if ($suratMasuk->file_surat && file_exists(storage_path('app/public/' . $suratMasuk->file_surat))) {
                unlink(storage_path('app/public/' . $suratMasuk->file_surat));
            }

            // Simpan file yang baru
            $filePath = $request->file('file_surat')->store('surat_masuk', 'public');
            $suratMasuk->file_surat = $filePath;
        }

        // Update data surat masuk
        $suratMasuk->update([
            'nomor_surat' => $request->nomor_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'tanggal_masuk' => $request->tanggal_masuk,
            'pengirim' => $request->pengirim,
            'perihal' => $request->perihal,
        ]);

        return redirect()->route('suratmasuk.index')
                         ->with('success', 'Surat Masuk updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Menemukan surat masuk berdasarkan id
        $suratMasuk = SuratMasuk::findOrFail($id);

        // Hapus file surat jika ada
        if ($suratMasuk->file_surat && file_exists(storage_path('app/public/' . $suratMasuk->file_surat))) {
            unlink(storage_path('app/public/' . $suratMasuk->file_surat));
        }

        // Menghapus data surat masuk
        $suratMasuk->delete();

        return redirect()->route('suratmasuk.index')
                         ->with('success', 'Surat Masuk deleted successfully.');
    }
}
