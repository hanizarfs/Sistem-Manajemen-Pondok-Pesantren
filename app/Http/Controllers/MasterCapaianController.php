<?php

// app/Http/Controllers/MasterCapaianController.php

namespace App\Http\Controllers;

use App\Models\MasterCapaian;
use Illuminate\Http\Request;

class MasterCapaianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Menerima input pencarian dan melakukan query berdasarkan keyword
        $keyword = $request->get('keyword');

        if ($keyword) {
            $masterCapaian = MasterCapaian::where('nama_capaian', 'LIKE', "%$keyword%")
                                          ->paginate(10);
        } else {
            $masterCapaian = MasterCapaian::paginate(10);
        }

        return view('mastercapaian.index', compact('masterCapaian'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Menampilkan form create data master capaian
        return view('mastercapaian.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_capaian' => 'required|unique:mastercapaian,nama_capaian',
        ]);

        // Membuat data master capaian baru
        MasterCapaian::create($request->all());

        return redirect()->route('mastercapaian.index')
                         ->with('success', 'Master Capaian created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Menampilkan detail master capaian
        $masterCapaian = MasterCapaian::findOrFail($id);
        return view('mastercapaian.show', compact('masterCapaian'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Menampilkan form edit data master capaian
        $masterCapaian = MasterCapaian::findOrFail($id);
        return view('mastercapaian.edit', compact('masterCapaian'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama_capaian' => 'required|unique:mastercapaian,nama_capaian,' . $id,
        ]);

        // Update data master capaian
        $masterCapaian = MasterCapaian::findOrFail($id);
        $masterCapaian->update($request->all());

        return redirect()->route('mastercapaian.index')
                         ->with('success', 'Master Capaian updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Menghapus data master capaian
        $masterCapaian = MasterCapaian::findOrFail($id);
        $masterCapaian->delete();

        return redirect()->route('mastercapaian.index')
                         ->with('success', 'Master Capaian deleted successfully.');
    }
}
