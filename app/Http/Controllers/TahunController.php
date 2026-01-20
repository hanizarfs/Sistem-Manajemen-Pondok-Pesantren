<?php

namespace App\Http\Controllers;
use App\Models\Tahun;
use Illuminate\Http\Request;

class TahunController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tahunPelajarans = TahunPelajaran::paginate(10);
        return view('tahun.index', compact('tahun_pelajarans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tahun.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|unique:tahun,tahun',
        ]);

        TahunPelajaran::create($request->all());

        return redirect()->route('tahun.index')
                         ->with('success', 'Tahun Pelajaran created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $tahunPelajaran = TahunPelajaran::findOrFail($id);
        return view('tahun.show', compact('tahunPelajaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tahunPelajaran = TahunPelajaran::findOrFail($id);
        return view('tahun.edit', compact('tahunPelajaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tahun' => 'required|unique:tahun,tahun,' . $id,
        ]);

        $tahunPelajaran = TahunPelajaran::findOrFail($id);
        $tahunPelajaran->update($request->all());

        return redirect()->route('tahun.index')
                         ->with('success', 'Tahun Pelajaran updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tahunPelajaran = TahunPelajaran::findOrFail($id);
        $tahunPelajaran->delete();

        return redirect()->route('tahun.index')
                         ->with('success', 'Tahun Pelajaran deleted successfully.');
    }
}
