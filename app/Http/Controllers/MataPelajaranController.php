<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil data mata pelajaran dengan pagination
        $mataPelajaran = MataPelajaran::paginate(10);
        return view('matapelajaran.index', compact('mataPelajaran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Menampilkan form untuk membuat data mata pelajaran
        return view('matapelajaran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|unique:matapelajaran,nama', // Pastikan nama mata pelajaran unik
        ]);

        // Membuat data mata pelajaran baru
        MataPelajaran::create($request->all());

        return redirect()->route('matapelajaran.index')
                         ->with('success', 'Mata pelajaran berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Menampilkan detail mata pelajaran
        $mataPelajaran = MataPelajaran::findOrFail($id);
        return view('matapelajaran.show', compact('mataPelajaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Menampilkan form edit data mata pelajaran
        $mataPelajaran = MataPelajaran::findOrFail($id);
        return view('matapelajaran.edit', compact('mataPelajaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|unique:matapelajaran,nama,' . $id, // Memastikan nama tetap unik
        ]);

        // Update data mata pelajaran
        $mataPelajaran = MataPelajaran::findOrFail($id);
        $mataPelajaran->update($request->all());

        return redirect()->route('matapelajaran.index')
                         ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Menghapus data mata pelajaran
        $mataPelajaran = MataPelajaran::findOrFail($id);
        $mataPelajaran->delete();

        return redirect()->route('matapelajaran.index')
                         ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
