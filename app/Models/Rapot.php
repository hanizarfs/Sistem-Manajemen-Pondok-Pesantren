<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rapot extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $guarded = [];

    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    public function nilaiTahsin()
    {
        return $this->hasOne(NilaiTahsin::class, 'santri_id',);
    }

    public function nilaiMataPelajaran()
    {
        return $this->hasMany(NilaiMataPelajaran::class, 'santri_id');
    }

    // public function nilaiTahsin()
    // {
    //     return $this->belongsTo(NilaiTahsin::class, 'nilai_tahsin_id');
    // }

    // public function nilaiMataPelajaran()
    // {
    //     return $this->belongsTo(NilaiMataPelajaran::class, 'nilai_mata_pelajaran_id');
    // }
}
