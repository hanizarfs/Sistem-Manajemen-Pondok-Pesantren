<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    use HasFactory;

    protected $table = 'surat_keluar';

    protected $fillable = [
        'tanggal_surat',
        'nomor_surat',
        'tanggal_surat_keluar',
        'tujuan',
        'perihal',
        'file_surat'
    ];
}
