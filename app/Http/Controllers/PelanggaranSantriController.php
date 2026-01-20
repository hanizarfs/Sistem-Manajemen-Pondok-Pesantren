<?php

namespace App\Http\Controllers;

use App\Models\PelanggaranSantri;
use App\Models\Santri;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class PelanggaranSantriController extends Controller
{
    // Menampilkan halaman daftar pelanggaran santri
    public function index()
    {
        $pelanggarans = PelanggaranSantri::with(['santri', 'tahunPelajaran'])->paginate(10);
        return view('pelanggaransantri.index', compact('pelanggarans'));
    }

    // Menampilkan form untuk menambah pelanggaran santri
    public function create()
    {
        $santris = Santri::all();
        $tahunPelajarans = TahunPelajaran::all();
        return view('pelanggaransantri.create', compact('santris', 'tahunPelajarans'));
    }

    // Menyimpan pelanggaran santri baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'nama_pelanggaran' => 'required|string|max:255',
            'hukuman' => 'required|string|max:255',
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajarans,id',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'required|date|after_or_equal:waktu_mulai',
            'status' => 'required|in:berjalan,selesai',
        ]);

        PelanggaranSantri::create($validated);

        return redirect()->route('pelanggaransantri.index')->with('success', 'Pelanggaran Santri berhasil ditambahkan');
    }

    // Menampilkan form untuk mengedit pelanggaran santri
    public function edit($id)
    {
        $pelanggaranSantri = PelanggaranSantri::findOrFail($id);  // Ensure you fetch the record based on the id
        $santris = Santri::all();
        $tahunPelajarans = TahunPelajaran::all();

        return view('pelanggaransantri.edit', compact('pelanggaranSantri', 'santris', 'tahunPelajarans'));
    }


    // Menyimpan perubahan pelanggaran santri
    public function update(Request $request, $id)
    {
        // Validate input fields
        $validated = $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'nama_pelanggaran' => 'required|string|max:255',
            'hukuman' => 'required|string|max:255',
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajarans,id',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'required|date|after_or_equal:waktu_mulai',
            'status' => 'required|in:berjalan,selesai',
        ]);

        // Fetch the existing PelanggaranSantri record by its id
        $pelanggaranSantri = PelanggaranSantri::findOrFail($id);

        // Update the record with validated data
        $pelanggaranSantri->update($validated);

        // Redirect back to the index route with success message
        return redirect()->route('pelanggaransantri.index')->with('success', 'Pelanggaran Santri berhasil diperbarui');
    }


    // Menghapus pelanggaran santri
    public function destroy($id)
    {

        $pelanggaranSantri = PelanggaranSantri::findOrFail($id);
        $pelanggaranSantri->delete();

        return redirect()->route('pelanggaransantri.index')->with('success', 'Pelanggaran Santri berhasil dihapus');
    }
}
