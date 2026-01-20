<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    // Display the list of profil
    public function index(Request $request)
    {
        $profils = Profil::paginate(10);  // Pagination of the profiles

        return view('profil.index', compact('profils'));
    }

    // Show the form to create a new profil
    public function create()
    {
        return view('profil.create');
    }

    // Store a new profil
    public function store(Request $request)
    {
        $request->validate([
            'nama_lembaga' => 'required|string|max:255',
            'alamat' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'nama_pimpinan' => 'required|string|max:255',
            'nama_kepala_pengurus' => 'required|string|max:255',
        ]);

        // Handle the logo image upload
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        Profil::create([
            'nama_lembaga' => $request->nama_lembaga,
            'alamat' => $request->alamat,
            'logo' => isset($logoPath) ? $logoPath : null,
            'nama_pimpinan' => $request->nama_pimpinan,
            'nama_kepala_pengurus' => $request->nama_kepala_pengurus,
        ]);

        return redirect()->route('profil.index')->with('success', 'Profil berhasil ditambahkan.');
    }

    // Show the details of a profil
    public function show($id)
    {
        $profil = Profil::findOrFail($id);
        return view('profil.show', compact('profil'));
    }

    // Show the form to edit a profil
    public function edit($id)
    {
        $profil = Profil::findOrFail($id);
        return view('profil.edit', compact('profil'));
    }

    // Update a profil
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lembaga' => 'required|string|max:255',
            'alamat' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'nama_pimpinan' => 'required|string|max:255',
            'nama_kepala_pengurus' => 'required|string|max:255',
        ]);

        $profil = Profil::findOrFail($id);

        // Handle the logo image upload if a new logo is uploaded
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
            // Delete old logo if exists
            if ($profil->logo) {
                \Storage::delete('public/' . $profil->logo);
            }
            $profil->logo = $logoPath;
        }

        $profil->update([
            'nama_lembaga' => $request->nama_lembaga,
            'alamat' => $request->alamat,
            'nama_pimpinan' => $request->nama_pimpinan,
            'nama_kepala_pengurus' => $request->nama_kepala_pengurus,
        ]);

        return redirect()->route('profil.index')->with('success', 'Profil berhasil diperbarui.');
    }

    // Delete a profil
    public function destroy($id)
    {
        $profil = Profil::findOrFail($id);

        // Delete the logo if it exists
        if ($profil->logo) {
            \Storage::delete('public/' . $profil->logo);
        }

        $profil->delete();

        return redirect()->route('profil.index')->with('success', 'Profil berhasil dihapus.');
    }
}
