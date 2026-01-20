<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Santri;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    /**
     * Tampilkan daftar kehadiran.
     */
    public function index(Request $request)
    {
        $kehadirans = Kehadiran::with(['santri', 'mataPelajaran'])
            ->when($request->keyword, function ($query) use ($request) {
                $query->whereHas('santri', function ($query) use ($request) {
                    $query->where('name', 'like', '%'.$request->keyword.'%');
                });
            })
            ->paginate(10);

        return view('kehadirans.index', compact('kehadirans'));
    }

    /**
     * Tampilkan form untuk membuat kehadiran baru.
     */
    public function create()
    {
        $santris = Santri::all();
        $mataPelajarans = MataPelajaran::all(); // Ambil data mata pelajaran dari database

        return view('kehadirans.create', compact('santris', 'mataPelajarans'));
    }

    /**
     * Simpan kehadiran baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'mata_pelajaran_id' => 'required|exists:matapelajaran,id',
            'tanggal' => 'required|date',
            'status_kehadiran' => 'required|in:Hadir,Izin,Sakit,Tanpa Keterangan',
        ]);

        Kehadiran::create([
            'santri_id' => $request->santri_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'tanggal' => $request->tanggal,
            'status_kehadiran' => $request->status_kehadiran,
        ]);

        return redirect()->route('kehadirans.index')
                         ->with('success', 'Kehadiran berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail kehadiran.
     */
    public function show($id)
    {
        $kehadiran = Kehadiran::with(['santri', 'mataPelajaran'])->findOrFail($id);
        return view('kehadirans.show', compact('kehadiran'));
    }

    /**
     * Tampilkan form untuk mengedit kehadiran.
     */
    public function edit($id)
    {
        $kehadiran = Kehadiran::findOrFail($id);
        $santris = Santri::all();
        $mataPelajarans = MataPelajaran::all();

        return view('kehadirans.edit', compact('kehadiran', 'santris', 'mataPelajarans'));
    }

    /**
     * Perbarui kehadiran.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'mata_pelajaran_id' => 'required|exists:matapelajaran,id',
            'tanggal' => 'required|date',
            'status_kehadiran' => 'required|in:Hadir,Izin,Sakit,Tanpa Keterangan',
        ]);

        $kehadiran = Kehadiran::findOrFail($id);
        $kehadiran->update([
            'santri_id' => $request->santri_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'tanggal' => $request->tanggal,
            'status_kehadiran' => $request->status_kehadiran,
        ]);

        return redirect()->route('kehadirans.index')
                         ->with('success', 'Kehadiran berhasil diperbarui.');
    }

    /**
     * Hapus kehadiran.
     */
    public function destroy($id)
    {
        $kehadiran = Kehadiran::findOrFail($id);
        $kehadiran->delete();

        return redirect()->route('kehadirans.index')
                         ->with('success', 'Kehadiran berhasil dihapus.');
    }
}
