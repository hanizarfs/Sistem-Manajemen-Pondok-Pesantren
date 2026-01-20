<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\MataPelajaran;
use App\Models\TahunPelajaran;
use App\Models\Kelas;
use Illuminate\Http\Request;

class JadwalPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil data JadwalPelajaran dengan relasi ke MataPelajaran, TahunPelajaran, dan Kelas
        $jadwalPelajarans = JadwalPelajaran::with(['mataPelajaran', 'tahunPelajaran', 'kelas'])->paginate(10);
        return view('jadwal_pelajarans.index', compact('jadwalPelajarans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Mengambil semua MataPelajaran, TahunPelajaran, dan Kelas untuk form pembuatan Jadwal Pelajaran
        $mataPelajarans = MataPelajaran::all();
        $tahunPelajarans = TahunPelajaran::all();
        $kelas = Kelas::all();
        return view('jadwal_pelajarans.create', compact('mataPelajarans', 'tahunPelajarans', 'kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input

        $request->validate([
            'mata_pelajaran_id' => 'required|exists:matapelajaran,id',
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajarans,id',
            'kelas_id' => 'required|exists:kelas,id',
            'hari' => 'required',
            'jam' => 'required',
            'pengajar' => 'required',
        ]);

        // Menyimpan data Jadwal Pelajaran
        JadwalPelajaran::create([
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'tahun_pelajaran_id' => $request->tahun_pelajaran_id,
            'kelas_id' => $request->kelas_id,
            'hari' => $request->hari, // Pastikan ini tidak kosong
            'jam' => $request->jam,   // Pastikan ini tidak kosong
            'pengajar' => $request->pengajar,
        ]);

        return redirect()->route('jadwal_pelajarans.index')
                         ->with('success', 'Jadwal Pelajaran berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Menampilkan detail Jadwal Pelajaran
        $jadwalPelajaran = JadwalPelajaran::with(['mataPelajaran', 'tahunPelajaran', 'kelas'])->findOrFail($id);
        return view('jadwal_pelajarans.show', compact('jadwalPelajaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Mengambil data Jadwal Pelajaran untuk diedit
        $jadwalPelajaran = JadwalPelajaran::findOrFail($id);

        // Mengambil data MataPelajaran, TahunPelajaran, dan Kelas untuk form edit
        $mataPelajarans = MataPelajaran::all();
        $tahunPelajarans = TahunPelajaran::all();
        $kelas = Kelas::all();

        return view('jadwal_pelajarans.edit', compact('jadwalPelajaran', 'mataPelajarans', 'tahunPelajarans', 'kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'mata_pelajaran_id' => 'required|exists:matapelajaran,id',
            'tahun_pelajaran_id' => 'required|exists:tahun_pelajarans,id',
            'kelas_id' => 'required|exists:kelas,id',
            'hari' => 'required',
            'hari' => 'required',
            'jam' => 'required',
            'pengajar' => 'required',
        ]);

        // Menemukan Jadwal Pelajaran berdasarkan ID
        $jadwalPelajaran = JadwalPelajaran::findOrFail($id);

        // Update data Jadwal Pelajaran
        $jadwalPelajaran->update([
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'tahun_pelajaran_id' => $request->tahun_pelajaran_id,
            'kelas_id' => $request->kelas_id,
            'hari' => $request->hari,  // Pastikan ini tidak kosong
            'jam' => $request->jam,    // Pastikan ini tidak kosong
            'pengajar' => $request->pengajar,
        ]);


        return redirect()->route('jadwal_pelajarans.index')
                         ->with('success', 'Jadwal Pelajaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Menghapus Jadwal Pelajaran
        $jadwalPelajaran = JadwalPelajaran::findOrFail($id);
        $jadwalPelajaran->delete();

        return redirect()->route('jadwal_pelajarans.index')
                         ->with('success', 'Jadwal Pelajaran berhasil dihapus.');
    }
}
