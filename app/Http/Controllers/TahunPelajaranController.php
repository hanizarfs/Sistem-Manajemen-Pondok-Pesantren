<?php

namespace App\Http\Controllers;

use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class TahunPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tahunPelajarans = TahunPelajaran::paginate(10);
        return view('tahun_pelajarans.index', compact('tahunPelajarans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tahun_pelajarans.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|unique:tahun_pelajarans,tahun',
            'semester' => 'required|unique:tahun_pelajarans,semester',
        ]);

        TahunPelajaran::create($request->all());

        return redirect()->route('tahun_pelajarans.index')
                         ->with('success', 'Tahun Pelajaran created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $tahunPelajaran = TahunPelajaran::findOrFail($id);
        return view('tahun_pelajarans.show', compact('tahunPelajaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tahunPelajaran = TahunPelajaran::findOrFail($id);
        return view('tahun_pelajarans.edit', compact('tahunPelajaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tahun' => 'required|unique:tahun_pelajarans,tahun,' . $id,
            'semester' => 'required|unique:tahun_pelajarans,semester,' . $id,
        ]);

        $tahunPelajaran = TahunPelajaran::findOrFail($id);
        $tahunPelajaran->update($request->all());

        return redirect()->route('tahun_pelajarans.index')
                         ->with('success', 'Tahun Pelajaran updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tahunPelajaran = TahunPelajaran::findOrFail($id);
        $tahunPelajaran->delete();

        return redirect()->route('tahun_pelajarans.index')
                         ->with('success', 'Tahun Pelajaran deleted successfully.');
    }
}
