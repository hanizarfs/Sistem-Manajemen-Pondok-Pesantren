<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kamar::query();
    
        // Cek apakah ada input pencarian
        if ($request->has('keyword')) {
            $keyword = $request->keyword;
            $query->where('nama_kamar', 'LIKE', "%$keyword%")
                  ->orWhere('wali_kamar', 'LIKE', "%$keyword%");
        }
    
        $kamars = $query->paginate(10);
    
        return view('kamar.index', compact('kamars'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kamar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_kamar' => 'required',
            'wali_kamar' => 'required',
        ]);

        // Simpan data
        Kamar::create($request->only(['nama_kamar', 'wali_kamar']));

        return redirect()->route('kamar.index')
                         ->with('success', 'Kamar created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $kamar = Kamar::findOrFail($id);
        return view('kamar.show', compact('kamar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kamar = Kamar::findOrFail($id);
        return view('kamar.edit', compact('kamar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama_kamar' => 'required',
            'wali_kamar' => 'required',
        ]);

        $kamar = Kamar::findOrFail($id);
        $kamar->update($request->only(['nama_kamar', 'wali_kamar']));

        return redirect()->route('kamar.index')
                         ->with('success', 'Kamar updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);
        $kamar->delete();

        return redirect()->route('kamar.index')
                         ->with('success', 'Kamar deleted successfully.');
    }
}
