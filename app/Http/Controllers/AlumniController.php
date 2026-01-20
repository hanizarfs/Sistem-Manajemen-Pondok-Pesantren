<?php

namespace App\Http\Controllers;
use App\Models\Santri;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class AlumniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = $request->get('keyword');
        $santris = Santri::query();

        if ($keyword) {
            $santris->where('name', 'like', "%{$keyword}%");
        }

        // Menampilkan data santri yang telah lulus (kelas 12, misalnya)
        $santris = $santris->where('kelas', '12')->paginate(10);

        return view('alumni.index', compact('santris'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
