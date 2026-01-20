<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Santri;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $kelas = Kelas::with('santris') // Mengambil kelas beserta santrinya
                    ->where('nama_kelas', 'like', '%' . $request->get('keyword') . '%')
                    ->paginate(10);

        return view('kelas.index', compact('kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Menampilkan form untuk membuat data kelas dengan daftar santri untuk dipilih
        $santris = Santri::all(); // Ambil semua santri
        return view('kelas.create', compact('santris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_kelas' => 'required|unique:kelas,nama_kelas',
            'santri_id' => 'required', // Pastikan ada array santri_ids
        ]);

        // Membuat kelas baru
        $kelas = Kelas::create([
            'nama_kelas' => $request->nama_kelas,
        ]);

        // Menyimpan santri yang dipilih dalam kelas
        $kelas->santris()->attach($request->santri_ids);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kelas $kelas)
    {
        // Menampilkan detail kelas beserta santri yang tergabung
        return view('kelas.show', compact('kelas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Menampilkan form edit kelas dengan santri yang sudah dipilih dan bisa memilih santri lain
        $kelas = Kelas::findOrFail($id); // Fetch kelas by ID
        $santris = Santri::all(); // All available santri
        return view('kelas.edit', compact('kelas', 'santris'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama_kelas' => 'required|unique:kelas,nama_kelas,' . $id, // Memastikan nama tetap unik
            'santri_ids' => 'required|array', // Pastikan ada array santri_ids
        ]);

        // Update data kelas
        $kelas = Kelas::findOrFail($id);
        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
        ]);

        // Update relasi santri
        $kelas->santris()->sync($request->santri_ids); // Sync santri yang dipilih

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus!');
    }

}
