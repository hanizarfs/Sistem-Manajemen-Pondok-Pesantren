<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Program::query();
    
        // Cek apakah ada input pencarian
        if ($request->has('keyword')) {
            $keyword = $request->keyword;
            $query->where('nama_program', 'LIKE', "%$keyword%");
        }
    
        $programs = $query->paginate(10);
    
        return view('program.index', compact('programs'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Menampilkan form create data program
        return view('program.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_program' => 'required|unique:programs,nama_program',
        ]);

        // Membuat data program baru
        Program::create($request->all());

        return redirect()->route('program.index')
                         ->with('success', 'Program created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Menampilkan detail program
        $program = Program::findOrFail($id);
        return view('program.show', compact('program'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Menampilkan form edit data program
        $program = Program::findOrFail($id);
        return view('program.edit', compact('program'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama_program' => 'required|unique:programs,nama_program,' . $id,
        ]);

        // Update data program
        $program = Program::findOrFail($id);
        $program->update($request->all());

        return redirect()->route('program.index')
                         ->with('success', 'Program updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Menghapus data program
        $program = Program::findOrFail($id);
        $program->delete();

        return redirect()->route('program.index')
                         ->with('success', 'Program deleted successfully.');
    }
}
