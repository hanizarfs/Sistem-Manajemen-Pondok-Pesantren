<?php

namespace App\Http\Controllers;

use App\Models\Rapot;
use App\Models\Santri;
use Illuminate\Http\Request;
// use Barryvdh\DomPDF\Facade as PDF;
use \PDF;
use Illuminate\Support\Facades\Response;

class RapotController extends Controller
{
    public function index(Request $request)
    {
        //     SELECT
        //     santris.id AS santri_id,
        //     santris.name,
        //     santris.nisn,
        //     santris.nism,
        //     santris.kelas,
        //     npm.mata_pelajaran_id,
        //     tahun_pelajarans.id AS tahun_pelajaran_id,
        //     npm.semester,
        //     npm.nilai,
        //     npm.predikat,
        //     npm.deskripsi,
        //     nt.kegiatan,
        //     nt.keterangan,
        //     nt.nilai AS nilai_tahsin
        // FROM santris
        // LEFT JOIN nilai_mata_pelajarans AS npm ON santris.id = npm.santri_id
        // LEFT JOIN tahun_pelajarans ON npm.tahun_pelajaran_id = tahun_pelajarans.id
        // LEFT JOIN nilai_tahsin AS nt ON santris.id = nt.santri_id;

        // Mengambil data santri beserta nilai tahsin dan mata pelajaran
        $createRapots = Santri::leftJoin('nilai_tahsin as nt', 'santris.id', '=', 'nt.santri_id')
            ->leftJoin('nilai_mata_pelajarans as npm', 'santris.id', '=', 'npm.santri_id')
            ->select(
                'santris.id as santri_id',
                'santris.kelas as kelas_santri',
                'santris.nisn as nisn_santri',
                'santris.nism as nism_santri',
                'nt.id as nilai_tahsin_id',
                'nt.kegiatan',
                'nt.keterangan',
                'npm.id as mata_pelajaran_id',
                'npm.nilai as nilai_mata_pelajaran'
            )
            ->get();

        // Simpan atau perbarui data ke dalam tabel rapots
        foreach ($createRapots as $data) {
            Rapot::updateOrCreate(
                ['santri_id' => $data->santri_id], // Menghindari duplikasi
                [
                    'kelas_santri' => $data->kelas_santri,
                    'nisn_santri' => $data->nisn_santri,
                    'nism_santri' => $data->nism_santri,
                    'nilai_tahsin_id' => $data->nilai_tahsin_id,
                    'kegiatan' => $data->kegiatan,
                    'keterangan' => $data->keterangan,
                    'mata_pelajaran_id' => $data->mata_pelajaran_id,
                    'nilai_mata_pelajaran' => $data->nilai_mata_pelajaran,
                    'catatan_orang_tua_wali' => 'Belum ada catatan' // Default jika kosong
                ]
            );
        }

        $rapots = Rapot::with(['santri', 'nilaiMataPelajaran'])
            ->when($request->keyword, function ($query) use ($request) {
                $query->whereHas('santri', function ($query) use ($request) {
                    $query->where('name', 'like', '%' . $request->keyword . '%');
                });
            })
            ->paginate(10);

        return view('rapot.index', compact('rapots'));
    }

    public function downloadPDF($id)
    {
        $rapot = Rapot::findOrFail($id);

        // Pastikan semua relasi aman dari null reference
        $data = [
            'santri' => $rapot->santri->name ?? '-',
            'kelas' => $rapot->kelas_santri ?? '-',
            'nisn' => $rapot->nisn_santri ?? '-',
            'nism' => $rapot->nism_santri ?? '-',
            'nilaiTahsin' => $rapot->nilaiTahsin->nilai ?? '-',
            'kegiatan' => $rapot->kegiatan ?? '-',
            'keterangan' => $rapot->keterangan ?? '-',
            'mataPelajaran' => $rapot->mataPelajaran->nama ?? '-',
            'nilai' => $rapot->nilai_mata_pelajaran ?? '-',
            'catatan' => $rapot->catatan_orang_tua_wali ?? '-',
        ];

        $pdf = PDF::loadView('rapot.pdf_template', compact('data'));

        return $pdf->download("Rapot_{$data['santri']}.pdf");
    }

    // public function download($id)
    // {
    //     $rapot = Rapot::findOrFail($id);

    //     // Pastikan semua relasi aman dari null reference
    //     $santri = $rapot->santri->name ?? '-';
    //     $kelas = $rapot->kelas_santri ?? '-';
    //     $nisn = $rapot->nisn_santri ?? '-';
    //     $nism = $rapot->nism_santri ?? '-';
    //     $nilaiTahsin = $rapot->nilaiTahsin->nilai ?? '-';
    //     $kegiatan = $rapot->kegiatan ?? '-';
    //     $keterangan = $rapot->keterangan ?? '-';
    //     $mataPelajaran = $rapot->mataPelajaran->nama ?? '-';
    //     $nilai = $rapot->nilai_mata_pelajaran ?? '-';
    //     $catatan = $rapot->catatan_orang_tua_wali ?? '-';

    //     $content = "Santri: $santri\n";
    //     $content .= "Kelas: $kelas\n";
    //     $content .= "NISN: $nisn\n";
    //     $content .= "NISM: $nism\n";
    //     $content .= "Nilai Tahsin: $nilaiTahsin\n";
    //     $content .= "Kegiatan: $kegiatan\n";
    //     $content .= "Keterangan: $keterangan\n";
    //     $content .= "Mata Pelajaran: $mataPelajaran\n";
    //     $content .= "Nilai: $nilai\n";
    //     $content .= "Catatan Orang Tua: $catatan\n";

    //     $fileName = "Rapot_$santri.csv";

    //     return Response::make($content, 200, [
    //         'Content-Type' => 'text/plain',
    //         'Content-Disposition' => "attachment; filename=\"$fileName\"",
    //     ]);
    // }


    // public function create()
    // {
    //     $santris = Santri::all();
    //     $mataPelajarans = MataPelajaran::all();
    //     $nilaiTahsin = NilaiTahsin::all();

    //     return view('rapot.create', compact('santris', 'mataPelajarans', 'nilaiTahsin'));
    // }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'santri_id' => 'required|exists:santris,id',
    //         'kelas_santri' => 'required|string|max:50',
    //         'nisn_santri' => 'required|string|max:20|unique:rapots,nisn_santri',
    //         'nism_santri' => 'required|string|max:20|unique:rapots,nism_santri',
    //         'nilai_tahsin_id' => 'required|exists:nilai_tahsin,id',
    //         'kegiatan' => 'required|string|max:100',
    //         'keterangan' => 'required|string',
    //         'mata_pelajaran_id' => 'required|exists:nilai_mata_pelajarans,id',
    //         'nilai_mata_pelajaran' => 'required|numeric|min:0|max:100',
    //         'catatan_orang_tua_wali' => 'nullable|string',
    //     ]);

    //     Rapot::create([
    //         'santri_id' => $request->santri_id,
    //         'kelas_santri' => $request->kelas_santri,
    //         'nisn_santri' => $request->nisn_santri,
    //         'nism_santri' => $request->nism_santri,
    //         'nilai_tahsin_id' => $request->nilai_tahsin_id,
    //         'kegiatan' => $request->kegiatan,
    //         'keterangan' => $request->keterangan,
    //         'mata_pelajaran_id' => $request->mata_pelajaran_id,
    //         'nilai_mata_pelajaran' => $request->nilai_mata_pelajaran,
    //         'catatan_orang_tua_wali' => $request->catatan_orang_tua_wali,
    //     ]);

    //     return redirect()->route('rapot.index')
    //                      ->with('success', 'Rapor berhasil ditambahkan.');
    // }
}
