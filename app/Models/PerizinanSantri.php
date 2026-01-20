<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerizinanSantri extends Model
{
    use HasFactory;

    protected $table = 'perizinansantri';

    protected $fillable = [
        'santri_id',
        'tahun_pelajaran_id',
        'keperluan',
        'waktu_mulai',
        'waktu_selesai',
        'status',
        'kelas',
        'program'

    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function tahunPelajaran()
    {
        return $this->belongsTo(TahunPelajaran::class);
    }
}
