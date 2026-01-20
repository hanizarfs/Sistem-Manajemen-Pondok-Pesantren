<?php

namespace App\Models;
use App\Models\TahunPelajaran;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class NilaiMataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'nilai_mata_pelajarans';

    protected $fillable = [
        'santri_id',
        'mata_pelajaran_id',
        'tahun_pelajaran_id',
        'semester',
        'nilai',
        'predikat',
        'deskripsi',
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

    public function tahunPelajaran()
    {
        return $this->belongsTo(TahunPelajaran::class, 'tahun_pelajaran_id');
    }


}
