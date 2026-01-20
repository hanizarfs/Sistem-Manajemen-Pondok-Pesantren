<?php

namespace App\Http\Controllers;

use App\Models\Pengajar;
use Illuminate\Http\Request;

class PengajarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pengajar::query();
    
        // Cek jika ada input pencarian
        if ($request->has('keyword')) {
            $keyword = $request->keyword;
            $query->where('nama', 'LIKE', "%$keyword%")
                ->orWhere('nik', 'LIKE', "%$keyword%")
                ->orWhere('ttl', 'LIKE', "%$keyword%")
                ->orWhere('jenis_kelamin', 'LIKE', "%$keyword%")
                ->orWhere('pendidikan', 'LIKE', "%$keyword%")
                ->orWhere('alamat', 'LIKE', "%$keyword%")
                ->orWhere('no_hp', 'LIKE', "%$keyword%");
        }
    
        $pengajars = $query->paginate(10);
    
        return view('pengajar.index', compact('pengajars'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pengajar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:pengajars',
            'nama' => 'required',
            'ttl' => 'required|date',
            'jenis_kelamin' => 'required',
            'pendidikan' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        Pengajar::create($request->all());

        return redirect()->route('pengajar.index')
                         ->with('success', 'Pengajar created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $pengajar = Pengajar::findOrFail($id);
        return view('pengajar.show', compact('pengajar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pengajar = Pengajar::findOrFail($id);
        return view('pengajar.edit', compact('pengajar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nik' => 'required|unique:pengajars,nik,' . $id,
            'nama' => 'required',
            'ttl' => 'required|date',
            'jenis_kelamin' => 'required',
            'pendidikan' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        $pengajar = Pengajar::findOrFail($id);
        $pengajar->update($request->all());

        return redirect()->route('pengajar.index')
                         ->with('success', 'Pengajar updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pengajar = Pengajar::findOrFail($id);
        $pengajar->delete();

        return redirect()->route('pengajar.index')
                         ->with('success', 'Pengajar deleted successfully.');
    }
}
