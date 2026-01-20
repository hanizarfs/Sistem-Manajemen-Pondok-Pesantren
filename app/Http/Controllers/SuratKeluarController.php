<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratKeluarController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->get('keyword');
        $suratKeluar = SuratKeluar::when($keyword, function ($query, $keyword) {
            return $query->where('no_surat', 'like', "%$keyword%")
                         ->orWhere('tujuan', 'like', "%$keyword%")
                         ->orWhere('perihal', 'like', "%$keyword%");
        })->paginate(10);

        return view('suratkeluar.index', compact('suratKeluar'));
    }

    public function create()
    {
        return view('suratkeluar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_surat' => 'required|date',
            'nomor_surat' => 'required',
            'tanggal_surat_keluar' => 'required|date',
            'tujuan' => 'required',
            'perihal' => 'required',
            'file_surat' => 'nullable|file|mimes:pdf,jpg,png',
        ]);

        $filePath = null;
        if ($request->hasFile('file_surat')) {
            $filePath = $request->file('file_surat')->store('surat_keluar', 'public');
        }

        SuratKeluar::create([
            'tanggal_surat' => $request->tanggal_surat,
            'nomor_surat' => $request->nomor_surat,
            'tanggal_surat_keluar' => $request->tanggal_surat_keluar,
            'tujuan' => $request->tujuan,
            'perihal' => $request->perihal,
            'file_surat' => $filePath,
        ]);

        return redirect()->route('suratkeluar.index')->with('success', 'Surat Keluar berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $suratKeluar = SuratKeluar::findOrFail($id);
        return view('suratkeluar.edit', compact('suratKeluar'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_surat' => 'required|date',
            'nomor_surat' => 'required',
            'tanggal_surat_keluar' => 'required|date',
            'tujuan' => 'required',
            'perihal' => 'required',
            'file_surat' => 'nullable|file|mimes:pdf,jpg,png',
        ]);

        $suratKeluar = SuratKeluar::findOrFail($id);
        $filePath = $suratKeluar->file_surat;

        if ($request->hasFile('file_surat')) {
            if ($filePath) {
                Storage::delete('public/' . $filePath);
            }
            $filePath = $request->file('file_surat')->store('surat_keluar', 'public');
        }

        $suratKeluar->update([
            'tanggal_surat' => $request->tanggal_surat,
            'nomor_surat' => $request->nomor_surat,
            'tanggal_surat_keluar' => $request->tanggal_surat_keluar,
            'tujuan' => $request->tujuan,
            'perihal' => $request->perihal,
            'file_surat' => $filePath,
        ]);

        return redirect()->route('suratkeluar.index')->with('success', 'Surat Keluar berhasil diupdate!');
    }

    public function destroy($id)
    {
        $suratKeluar = SuratKeluar::findOrFail($id);

        if ($suratKeluar->file_surat) {
            Storage::delete('public/' . $suratKeluar->file_surat);
        }

        $suratKeluar->delete();
        return redirect()->route('suratkeluar.index')->with('success', 'Surat Keluar berhasil dihapus!');
    }
}
