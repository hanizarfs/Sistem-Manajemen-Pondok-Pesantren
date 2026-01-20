<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'santri_id',
    ];

    public function santris()
    {
        return $this->belongsToMany(Santri::class, 'kelas_santri', 'kelas_id', 'santri_id');
    }

    public function jadwalPelajarans()
    {
        return $this->hasMany(JadwalPelajaran::class, 'kelas_id', 'id');
    }
}
