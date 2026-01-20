<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiTahsin extends Model
{
    use HasFactory;

    protected $table = 'nilai_tahsin'; // Nama tabel

    protected $fillable = [
        'santri_id',
        'tanggal',
        'kegiatan',
        'keterangan',
        'nilai',
    ];

    /**
     * Relasi ke tabel santris
     */
    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }
}
