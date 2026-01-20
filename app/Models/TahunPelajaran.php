<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunPelajaran extends Model
{
    use HasFactory;

    protected $table = 'tahun_pelajarans';

    protected $fillable = [
        'tahun',
        'semester'
    ];

    public function jadwalPelajarans()
    {
        return $this->hasMany(JadwalPelajaran::class);
    }

    public function nilaiMataPelajarans()
    {
        return $this->hasMany(NilaiMataPelajaran::class, 'tahun_pelajaran_id');
    }

}
