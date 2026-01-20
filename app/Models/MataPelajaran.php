<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'matapelajaran'; // Nama tabel
    protected $fillable = ['nama']; // Kolom yang bisa diisi

    public function jadwalPelajarans()
    {
        return $this->hasMany(JadwalPelajaran::class);
    }

    public function santris()
    {
        return $this->belongsToMany(Santri::class, 'nilai_mata_pelajarans')
                    ->withPivot('nilai', 'predikat', 'deskripsi')
                    ->withTimestamps();
    }

    public function nilaiMataPelajarans()
    {
        return $this->hasMany(NilaiMataPelajaran::class, 'mata_pelajaran_id');
    }

    public function kehadirans()
    {
        return $this->hasMany(Kehadiran::class, 'mata_pelajaran_id');
    }

}
