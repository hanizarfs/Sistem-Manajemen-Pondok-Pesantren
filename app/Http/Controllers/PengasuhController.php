<?php

namespace App\Http\Controllers;

use App\Models\Pengasuh;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PengasuhExport;

class PengasuhController extends Controller
{
    // Display a listing of the resources
    public function index(Request $request)
    {
        $pengasuhs = Pengasuh::latest()->paginate(10); // Menampilkan data terbaru dengan paginasi
    
        $keyword = $request->keyword; // Mengambil input pencarian
        if ($keyword) {
            $pengasuhs = Pengasuh::where('nama', 'LIKE', "%$keyword%")
                ->orWhere('nik', 'LIKE', "%$keyword%")
                ->orWhere('ttl', 'LIKE', "%$keyword%")
                ->orWhere('jenis_kelamin', 'LIKE', "%$keyword%")
                ->orWhere('pendidikan', 'LIKE', "%$keyword%")
                ->orWhere('alamat', 'LIKE', "%$keyword%")
                ->orWhere('no_hp', 'LIKE', "%$keyword%")
                ->latest()
                ->paginate(10);
        }
    
        return view('pengasuh.index', compact('pengasuhs'));
    }


    // Show the form for creating a new resource
    public function create()
    {
        return view('pengasuh.create');
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:pengasuhs',
            'nama' => 'required',
            'ttl' => 'required|date',
            'jenis_kelamin' => 'required',
            'pendidikan' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        Pengasuh::create($request->all());

        return redirect()->route('pengasuh.index')
                        ->with('success', 'Pengasuh created successfully.');
    }

    // Display the specified resource
    public function show($id)
    {
        $pengasuh = Pengasuh::findOrFail($id);
        return view('pengasuh.show', compact('pengasuh'));
    }

    // Show the form for editing the specified resource
    public function edit($id)
    {
        $pengasuh = Pengasuh::findOrFail($id);
        return view('pengasuh.edit', compact('pengasuh'));
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'nik' => 'required|unique:pengasuhs,nik,' . $id,
            'nama' => 'required',
            'ttl' => 'required|date',
            'jenis_kelamin' => 'required',
            'pendidikan' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        $pengasuh = Pengasuh::findOrFail($id);
        $pengasuh->update($request->all());

        return redirect()->route('pengasuh.index')
                        ->with('success', 'Pengasuh updated successfully.');
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $pengasuh = Pengasuh::findOrFail($id);
        $pengasuh->delete();

        return redirect()->route('pengasuh.index')
                        ->with('success', 'Pengasuh deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new PengasuhExport, 'pengasuh.xlsx');
    }
}
