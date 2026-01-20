<?php

namespace App\Models;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    use HasFactory, Uuids;

    public $incrementing = false;
    protected $guarded = [];

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function registration_cost()
    {
        return $this->hasOne(RegistrationCost::class);
    }

    public function syahriahs()
    {
        return $this->hasMany(Syahriah::class);
    }

    public function room()
    {
        return $this->hasOne(Room::class, 'santri_id');
    }

    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_santri', 'santri_id', 'kelas_id');
    }

    public function mataPelajarans()
    {
        return $this->belongsToMany(MataPelajaran::class, 'nilai_mata_pelajarans')
                    ->withPivot('nilai', 'predikat', 'deskripsi')
                    ->withTimestamps();
    }

    public function nilaiMataPelajarans()
    {
        return $this->hasMany(NilaiMataPelajaran::class, 'santri_id');
    }

    public function kehadirans()
    {
        return $this->hasMany(Kehadiran::class, 'santri_id');
    }

}
