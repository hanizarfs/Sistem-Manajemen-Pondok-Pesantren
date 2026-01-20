<?php

namespace App\Models;

use App\Models\Santri;
use App\Models\MataPelajaran;  // Pastikan untuk menggunakan model MataPelajaran
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    use HasFactory;

    protected $table = 'kehadirans';

    protected $fillable = [
        'santri_id',
        'mata_pelajaran_id', // Pastikan ada kolom ini di tabel kehadirans
        'tanggal',
        'status_kehadiran',
    ];

    /**
     * Relasi ke model Santri.
     */
    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    /**
     * Relasi ke model MataPelajaran.
     */
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }
}
