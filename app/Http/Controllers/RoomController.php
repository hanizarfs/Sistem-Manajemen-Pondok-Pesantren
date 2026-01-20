<?php

namespace App\Http\Controllers;


use App\Models\Room;
use App\Models\Santri;
use App\Models\Kamar; // Add Kamar model for room names
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // Menampilkan halaman daftar kamar
    public function index(Request $request)
    {
        // Ambil data dengan pagination, perhatikan `keyword` untuk pencarian
        $rooms = Room::with(['santri', 'kamar'])
                    ->when($request->has('keyword'), function ($query) use ($request) {
                        $query->whereHas('kamar', function($q) use ($request) {
                            $q->where('nama_kamar', 'like', '%' . $request->keyword . '%');
                        })
                        ->orWhereHas('santri', function($q) use ($request) {
                            $q->where('name', 'like', '%' . $request->keyword . '%');
                        });
                    })
                    ->paginate(10); // Ubah get() menjadi paginate(10)

        return view('rooms.index', compact('rooms'));
    }


    // Menampilkan form untuk menambah kamar
    public function create()
    {
        $santris = Santri::all(); // Ambil data santri untuk memilih yang mengisi kamar
        $kamars = Kamar::all(); // Ambil data kamar untuk memilih nama kamar
        return view('rooms.create', compact('santris', 'kamars'));
    }

    // Menyimpan data kamar
    public function store(Request $request)
    {
        $request->validate([
            'kamar_id' => 'required|exists:kamars,id', // Validasi kamar_id
            'santri_id' => 'nullable|exists:santris,id', // Relasi dengan santri
        ]);

        Room::create($request->all());

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    // Menampilkan detail kamar
    public function show($id)
    {
        $room = Room::with(['santri', 'kamar'])->findOrFail($id);
        return view('room.show', compact('room'));
    }

    // Menampilkan form untuk edit kamar
    public function edit($id)
    {
        $room = Room::with(['santri', 'kamar'])->findOrFail($id);
        $santris = Santri::all();
        $kamars = Kamar::all();
        return view('rooms.edit', compact('room', 'santris', 'kamars'));
    }

    // Mengupdate data kamar
    public function update(Request $request, $id)
    {
        $request->validate([
            'kamar_id' => 'required|exists:kamars,id', // Validasi kamar_id
            'santri_id' => 'nullable|exists:santris,id',
        ]);

        $room = Room::findOrFail($id);
        $room->update($request->all());

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    // Menghapus kamar
    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }
}
