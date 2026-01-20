<?php

// app/Models/MasterCapaian.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterCapaian extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika berbeda dengan nama model (optional)
    protected $table = 'mastercapaian'; // Nama tabel

    // Tentukan kolom yang bisa diisi
    protected $fillable = [
        'nama_capaian',
    ];
}
