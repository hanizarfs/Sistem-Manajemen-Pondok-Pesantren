<?php

namespace App\Http\Controllers;

use App\Models\PerizinanSantri;
use App\Models\Santri;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class PerizinanSantriController extends Controller
{
    public function index()
    {
        // Ambil semua perizinan santri dengan relasi
        $perizinans = PerizinanSantri::with(['santri', 'tahunPelajaran'])->paginate(10);
        return view('perizinansantri.index', compact('perizinans'));
    }

    public function create()
    {
        // Ambil data santri dan tahun pelajaran untuk pilihan dropdown
        $santris = Santri::all();
        $tahunPelajarans = TahunPelajaran::all();
        return view('perizinansantri.create', compact('santris', 'tahunPelajarans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajarans,id',
            'keperluan' => 'required|string|max:255',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
            'status' => 'required|in:sesuai,terlambat',
        ]);

        // Ambil data santri untuk mendapatkan program dan kelas
        $santri = Santri::findOrFail($request->santri_id);

        // Menyimpan data perizinan
        PerizinanSantri::create([
            'santri_id' => $request->santri_id,
            'tahun_pelajaran_id' => $request->tahun_pelajaran_id,
            'keperluan' => $request->keperluan,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'status' => $request->status,
            'program' => $santri->program, // Ambil nilai program dari santri
            'kelas' => $santri->kelas, // Ambil nilai kelas dari santri
        ]);

        return redirect()->route('perizinansantri.index')->with('success', 'Perizinan berhasil dibuat.');
    }

    public function edit($id)
    {
        $perizinan = PerizinanSantri::findOrFail($id);
        $santris = Santri::all();
        $tahunPelajarans = TahunPelajaran::all();
        return view('perizinansantri.edit', compact('perizinan', 'santris', 'tahunPelajarans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajarans,id',
            'keperluan' => 'required|string|max:255',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
            'status' => 'required|in:sesuai,terlambat',
        ]);

        $perizinan = PerizinanSantri::findOrFail($id);
        $perizinan->update($request->all());

        return redirect()->route('perizinansantri.index')->with('success', 'Perizinan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $perizinan = PerizinanSantri::findOrFail($id);
        $perizinan->delete();

        return redirect()->route('perizinansantri.index')->with('success', 'Perizinan berhasil dihapus.');
    }
}
