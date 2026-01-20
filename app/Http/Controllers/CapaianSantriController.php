<?php

namespace App\Http\Controllers;

use App\Models\CapaianSantri;
use App\Models\Santri;
use Illuminate\Http\Request;

class CapaianSantriController extends Controller
{
    // Display the list of capaian santri
    public function index(Request $request)
    {
        $capaianSantris = CapaianSantri::with('santri')
            ->when($request->has('keyword'), function ($query) use ($request) {
                $query->whereHas('santri', function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->keyword . '%');
                });
            })
            ->paginate(10);

        return view('capaian_santris.index', compact('capaianSantris'));
    }

    // Show the form to create a new capaian
    public function create()
    {
        $santris = Santri::all();
        return view('capaian_santris.create', compact('santris'));
    }

    // Store a new capaian
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'tanggal' => 'required|date',
            'capaian' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        CapaianSantri::create($request->all());

        return redirect()->route('capaian_santris.index')->with('success', 'Capaian berhasil ditambahkan.');
    }

    // Show the details of a capaian
    public function show($id)
    {
        $capaianSantri = CapaianSantri::with('santri')->findOrFail($id);
        return view('capaian_santris.show', compact('capaianSantri'));
    }

    // Show the form to edit a capaian
    public function edit($id)
    {
        $capaianSantri = CapaianSantri::findOrFail($id);
        $santris = Santri::all();
        return view('capaian_santris.edit', compact('capaianSantri', 'santris'));
    }

    // Update a capaian
    public function update(Request $request, $id)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'tanggal' => 'required|date',
            'capaian' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $capaianSantri = CapaianSantri::findOrFail($id);
        $capaianSantri->update($request->all());

        return redirect()->route('capaian_santris.index')->with('success', 'Capaian berhasil diperbarui.');
    }

    // Delete a capaian
    public function destroy($id)
    {
        $capaianSantri = CapaianSantri::findOrFail($id);
        $capaianSantri->delete();

        return redirect()->route('capaian_santris.index')->with('success', 'Capaian berhasil dihapus.');
    }
}
