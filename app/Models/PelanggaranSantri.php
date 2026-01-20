<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PelanggaranSantri extends Model
{
    use HasFactory;

    // Tentukan nama tabel (jika berbeda dengan nama model, dalam hal ini pelanggaran_santri)
    protected $table = 'pelanggaran_santri';
    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];
    // Tentukan kolom yang dapat diisi (fillable)
    protected $fillable = [
        'santri_id',
        'nama_pelanggaran',
        'hukuman',
        'tahun_pelajaran_id',
        'waktu_mulai',
        'waktu_selesai',
        'status',
        'kelas',
        ''
    ];

    // Tentukan relasi dengan model Santri
    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    // Tentukan relasi dengan model TahunPelajaran
    public function tahunPelajaran()
    {
        return $this->belongsTo(TahunPelajaran::class, 'tahun_pelajaran_id');
    }
}
